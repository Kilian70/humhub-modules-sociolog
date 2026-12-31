"""Static HumHub symbol review. Never import or execute module PHP."""
import argparse
import json
from pathlib import Path
import re
import subprocess
import sys

try:
    from tree_sitter import Language, Parser
    import tree_sitter_php
except ImportError:
    sys.exit("API-Prüfung nicht ausgeführt. Installiere tree-sitter und tree-sitter-php.")

PARSER = Parser(Language(tree_sitter_php.language_php()))
NAMES = {'name', 'qualified_name', 'relative_name'}
TYPES = {'class_declaration', 'interface_declaration', 'trait_declaration', 'enum_declaration'}
EXCLUDE = {'.git', 'vendor', 'node_modules', 'references', 'runtime', 'messages', 'resources'}


def files(root):
    for path in sorted(root.rglob('*.php')):
        if not path.is_symlink() and not EXCLUDE.intersection(path.relative_to(root).parts[:-1]):
            yield path


def text(node):
    return node.text.decode('utf-8', 'replace') if node else ''


def deprecated(node):
    previous = node.prev_named_sibling
    return bool(previous and previous.type == 'comment' and re.search(r'(?m)^\s*(?:/\*+|\*)\s*@deprecated\b', text(previous)))


def walk(node):
    yield node
    for child in node.named_children:
        yield from walk(child)


def scopes(nodes, namespace=''):
    aliases = {}
    for node in nodes:
        if node.type == 'namespace_definition':
            name = text(node.child_by_field_name('name'))
            body = node.child_by_field_name('body')
            if body:
                yield from scopes(body.named_children, name)
            else:
                namespace, aliases = name, {}
        elif node.type == 'namespace_use_declaration':
            group = node.child_by_field_name('body')
            prefix = text(node.named_children[0]) + '\\' if group else ''
            for clause in (group or node).named_children:
                if clause.type != 'namespace_use_clause' or clause.child_by_field_name('type'):
                    continue
                full = (prefix + text(clause.named_children[0])).strip('\\')
                alias = text(clause.child_by_field_name('alias')) or full.split('\\')[-1]
                aliases[alias.lower()] = full
        else:
            yield node, namespace, aliases


def resolve(raw, ns, aliases):
    if raw.startswith('\\'):
        return raw[1:]
    first, sep, rest = raw.partition('\\')
    if first.lower() in aliases:
        return aliases[first.lower()] + sep + rest
    return '\\'.join(filter(None, (ns, rest if first.lower() == 'namespace' else raw)))


def parse(path):
    return PARSER.parse(path.read_bytes()).root_node


def index(paths):
    symbols = {}
    for path in paths:
        for node, ns, aliases in scopes(parse(path).named_children):
            if node.type not in TYPES:
                continue
            name = resolve(text(node.child_by_field_name('name')), ns, {})
            parents, members = [], {}
            body = node.child_by_field_name('body')
            if not body:
                continue
            for item in node.named_children + body.named_children:
                if item.type in ('base_clause', 'class_interface_clause', 'use_declaration'):
                    parents.extend(resolve(text(n), ns, aliases).lower()
                                   for n in item.named_children if n.type in NAMES)
                elif item.type == 'method_declaration':
                    members[text(item.child_by_field_name('name')).lower() + '()'] = deprecated(item)
                elif item.type == 'const_declaration':
                    for child in item.named_children:
                        if child.type == 'const_element':
                            members[text(child.named_children[0])] = deprecated(item)
                elif item.type == 'enum_case':
                    members[text(item.child_by_field_name('name'))] = deprecated(item)
            mixins = []
            doc = node.prev_named_sibling
            if doc and doc.type == 'comment':
                mixins = [resolve(m, ns, aliases).lower()
                          for m in re.findall(r'@mixin\s+([\\\w]+)', text(doc))]
            symbols[name.lower()] = (parents, members, deprecated(node), mixins)
    return symbols


def core_index(root):
    source = root / 'protected/humhub'
    if not (source / 'modules/user/models/User.php').is_file():
        raise ValueError(f'Kein HumHub-Kern unter {root}')
    result = index(p for p in files(source) if 'tests' not in p.relative_to(source).parts)
    if r'humhub\modules\user\models\user' not in result:
        raise ValueError('User-Klasse konnte nicht indiziert werden')
    yii = root / 'protected/vendor/yiisoft/yii2'
    for dependency in (yii, yii.parent / 'yii2-bootstrap5/src'):
        if dependency.is_dir():
            result.update(index(files(dependency)))
    return result


def lookup(symbols, name, member):
    key = name.lower()
    if key not in symbols:
        return 'CLASS'
    if not member:
        return 'DEPRECATED' if symbols[key][2] else None
    wanted = member.lower() if member.endswith('()') else member
    pending, seen, incomplete = [key], set(), False
    while pending:
        cls = pending.pop()
        if cls in seen:
            continue
        seen.add(cls)
        if cls in ('arrayaccess', 'iteratoraggregate', 'countable', 'jsonserializable', 'stringable'):
            continue
        if cls not in symbols:
            incomplete = True
            continue
        parents, members, _, mixins = symbols[cls]
        if wanted.endswith('()'):
            pending.extend(mixins)
        if wanted in members:
            return 'DEPRECATED' if members[wanted] else None
        pending.extend(reversed(parents))
    if incomplete:
        return 'UNRESOLVED'
    return 'METHOD' if member.endswith('()') else 'CONST'


def references(node, variables):
    if node.type in ('method_declaration', 'function_definition', 'anonymous_function', 'arrow_function'):
        variables = {}
    if node.type in ('simple_parameter', 'property_promotion_parameter'):
        hint = node.child_by_field_name('type')
        if hint and hint.type in ('named_type', 'optional_type'):
            variables[text(node.child_by_field_name('name'))] = text(hint).lstrip('?')
    if node.type == 'assignment_expression':
        left, right = (node.child_by_field_name(k) for k in ('left', 'right'))
        if left and left.type == 'variable_name':
            variables.pop(text(left), None)
            if right and right.type == 'object_creation_expression' and right.named_children:
                target = right.named_children[0]
                if target.type in NAMES:
                    variables[text(left)] = text(target)
    if node.type in ('base_clause', 'class_interface_clause', 'use_declaration', 'named_type',
                     'object_creation_expression', 'attribute'):
        for child in node.named_children:
            if child.type in NAMES:
                yield child, text(child), ''
    elif node.type in ('scoped_call_expression', 'class_constant_access_expression'):
        children = [n for n in node.named_children if n.type != 'comment']
        if len(children) >= 2 and children[0].type in NAMES and children[1].type == 'name':
            member = text(children[1])
            if node.type == 'scoped_call_expression':
                member += '()'
            yield node, text(children[0]), '' if member.lower() == 'class' else member
    elif node.type in ('member_call_expression', 'nullsafe_member_call_expression'):
        obj, method = node.child_by_field_name('object'), node.child_by_field_name('name')
        if text(obj) in variables and method and method.type == 'name':
            yield node, variables[text(obj)], text(method) + '()'
    for child in node.named_children:
        yield from references(child, variables)


def guarded_constant(ref, raw, member):
    node = ref
    while node.parent is not None:
        parent = node.parent
        if parent.type == 'if_statement' and parent.child_by_field_name('body') == node:
            condition = text(parent.child_by_field_name('condition'))
            pattern = (r"\(\s*\\?defined\s*\(\s*" + re.escape(raw)
                       + r"""\s*::class\s*\.\s*(['"])::""" + re.escape(member)
                       + r"\1\s*\)\s*\)")
            if re.fullmatch(pattern, condition):
                return True
        node = parent
    return False


def scan(root, core):
    paths = list(files(root))
    if not paths:
        raise ValueError(f'Keine PHP-Quellen in {root}')
    test_paths, module_paths = [], []
    for path in paths:
        destination = test_paths if 'tests' in path.relative_to(root).parts[:-1] else module_paths
        destination.append(path)
    # Test doubles can reuse module class names. Their declarations are fallback symbols.
    symbols = {**index(test_paths), **index(module_paths), **core}
    results = set()
    for path in paths:
        tree = parse(path)
        source = str(path.relative_to(root))
        if tree.has_error:
            results.add((source, 1, 'PARSE', 'PHP nur teilweise lesbar'))
        variables = {}
        for node, ns, aliases in scopes(tree.named_children):
            for ref, raw, member in references(node, variables):
                if raw.lower() in ('static', 'self', 'parent'):
                    continue
                name = resolve(raw, ns, aliases)
                if not name.lower().startswith('humhub\\'):
                    continue
                kind = lookup(symbols, name, member)
                if kind == 'CONST' and guarded_constant(ref, raw, member):
                    kind = 'CONDITIONAL'
                if kind:
                    results.add((source, ref.start_point.row + 1, kind, name + ('::' + member if member else '')))
    return len(paths), sorted(results)


def verify(root, target):
    sha = target['core_commit'].lower()
    if not re.fullmatch('[0-9a-f]{40}', sha):
        raise ValueError('Ungültiger Zielcommit')
    head = subprocess.check_output(['git', '-C', str(root), 'rev-parse', 'HEAD'], text=True).strip()
    if head != sha or subprocess.check_output(
            ['git', '-C', str(root), 'status', '--porcelain', '--', 'protected/humhub', 'composer.lock']):
        raise ValueError('Zielstand fehlt oder enthält lokale Änderungen: ' + sha)
    config = (root / 'protected/humhub/config/common.php').read_text()
    if not re.search(r"""['"]version['"]\s*=>\s*['"]""" + re.escape(target['humhub_version']) + "['\"]", config):
        raise ValueError('Versionsangabe im Kern stimmt nicht mit dem Ziel überein')


def checkout(repo, sha, dest):
    """Only fixed upstream origins. Never run Composer, plugins or PHP."""
    if not re.fullmatch('[0-9a-f]{40}', sha):
        raise ValueError('Ungültiger Commit')
    if not dest.exists():
        dest.mkdir(parents=True)
        git = ['git', '-C', str(dest)]
        subprocess.run(git + ['init', '-q'], check=True)
        subprocess.run(git + ['fetch', '-q', '--no-tags', '--depth=1',
                              f'https://github.com/{repo}.git', sha], check=True)
        subprocess.run(git + ['checkout', '-q', '--detach', sha], check=True)
    if subprocess.check_output(['git', '-C', str(dest), 'rev-parse', 'HEAD'], text=True).strip() != sha:
        raise ValueError('Abweichender Commit unter ' + str(dest))


def prepare(root, target):
    checkout('humhub/humhub', target['core_commit'].lower(), root)
    verify(root, target)
    lock = json.loads((root / 'composer.lock').read_text())
    for package in lock['packages']:
        name = package['name']
        origins = {'yiisoft/yii2': 'yiisoft/yii2-framework',
                   'yiisoft/yii2-bootstrap5': 'yiisoft/yii2-bootstrap5'}
        if name in origins:
            checkout(origins[name], package['source']['reference'], root / 'protected/vendor' / name)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--root', type=Path, default=Path('.'))
    parser.add_argument('--cores', type=Path, required=True, help='Verzeichnis mit Git-Checkouts je Commit')
    parser.add_argument('--fetch', action='store_true', help='Fehlende Zielquellen von GitHub beziehen')
    args = parser.parse_args()
    targets = json.loads((args.root / '.humhub-ai.json').read_text())['targets']
    if not targets:
        raise ValueError('Keine Zielversionen')
    status = 0
    for target in targets:
        version = target['humhub_version']
        try:
            sha = target['core_commit'].lower()
            if not re.fullmatch('[0-9a-f]{40}', sha):
                raise ValueError('Ungültiger Kern-Commit')
            root = args.cores / sha
            if args.fetch:
                prepare(root, target)
            verify(root, target)
            count, findings = scan(args.root, core_index(root))
            print(f'HumHub {version} {target["core_commit"]}: {count} PHP-Dateien, {len(findings)} Hinweise')
            for path, line, kind, symbol in findings:
                print(f'{path}:{line}: [HH-API-{kind}] {symbol}')
                if kind in ('CONST', 'METHOD', 'PARSE'):
                    status = max(status, 1)
        except (OSError, ValueError, subprocess.CalledProcessError) as exc:
            print(f'HumHub {version}: ungeprüft – {exc}', file=sys.stderr)
            status = 2
    return status


if __name__ == '__main__':
    sys.exit(main())
