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


def guard_call(node, function):
    """Recognise only an exact, positive builtin call in an if/elseif condition."""
    condition = node.child_by_field_name('condition')
    if not condition or condition.type != 'parenthesized_expression':
        return None
    children = condition.named_children
    if len(children) != 1 or children[0].type != 'function_call_expression':
        return None
    call = children[0]
    if text(call.child_by_field_name('function')).lower() not in (function, '\\' + function):
        return None
    args = call.child_by_field_name('arguments')
    if not args or any(n.type != 'argument' or len(n.named_children) != 1 for n in args.named_children):
        return None
    return [a.named_children[0] for a in args.named_children]


def class_guard(node, ns, aliases):
    args = guard_call(node, 'class_exists')
    if not args or len(args) != 1 or args[0].type != 'class_constant_access_expression':
        return None
    parts = args[0].named_children
    if len(parts) != 2 or parts[0].type not in NAMES or text(parts[1]).lower() != 'class':
        return None
    return resolve(text(parts[0]), ns, aliases)


def local_declaration_types(paths):
    """Collect independent declaration evidence before choosing any if branch."""
    types = {}
    for path in paths:
        for outer, ns, _ in scopes(parse(path).named_children):
            if outer.type in TYPES:
                name = resolve(text(outer.child_by_field_name('name')), ns, {})
                types[name.lower()] = outer.type
            else:
                # A runtime declaration is neither proof of presence nor of
                # absence. Never use a selected branch to prove its own guard.
                for node in walk(outer):
                    if node.type in TYPES:
                        name = resolve(text(node.child_by_field_name('name')), ns, {})
                        types.setdefault(name.lower(), None)
    return types


def class_presence(name, core, local_types):
    """Use known declarations before inferring absence from a core namespace."""
    if not name or not name.lower().startswith('humhub\\'):
        return None
    key = name.lower()
    if key in core:
        return core[key][4] in ('class_declaration', 'enum_declaration')
    if key in local_types:
        kind = local_types[key]
        return None if kind is None else kind in ('class_declaration', 'enum_declaration')
    namespace = key.rpartition('\\')[0]
    if any(symbol.rpartition('\\')[0] == namespace for symbol in core):
        return False
    return None


def if_declarations(node, ns, aliases, core, local_types):
    if node.type in TYPES:
        yield node
    elif node.type == 'if_statement' and core is not None:
        # Only exact two-way class-existence branches. Do not flatten unknown,
        # complex or nested runtime declarations into a last-wins symbol.
        alternatives = [c for c in node.named_children if c.type in ('else_clause', 'else_if_clause')]
        if len(alternatives) != 1 or alternatives[0].type != 'else_clause':
            return
        present = class_presence(class_guard(node, ns, aliases), core, local_types)
        if present is None:
            return
        selected = node if present else alternatives[0]
        body = selected.child_by_field_name('body')
        if body:
            for child in (body.named_children if body.type == 'compound_statement' else [body]):
                if child.type in TYPES:
                    yield child


def index(paths, core=None, local_types=None):
    symbols = {}
    for path in paths:
        for outer, ns, aliases in scopes(parse(path).named_children):
            for node in if_declarations(outer, ns, aliases, core, local_types or {}):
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
                symbols[name.lower()] = (parents, members, deprecated(node), mixins, node.type)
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
        parents, members, _, mixins, _ = symbols[cls]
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


def guarded_class_branch(ref, ns, aliases, core, local_types, kind, name, member):
    """Keep findings in statically inactive exact class branches as conditional."""
    node = ref
    while node.parent is not None:
        parent = node.parent
        if parent.type in ('if_statement', 'else_if_clause'):
            guard = class_guard(parent, ns, aliases)
            if guard:
                # A missing ::class operand of the existence probe itself is
                # intentional, not a missing class instantiation.
                if (node == parent.child_by_field_name('condition') and
                        kind == 'CLASS' and not member and guard.lower() == name.lower() and
                        ref.type == 'class_constant_access_expression'):
                    return True
                present = class_presence(guard, core, local_types)
                if node == parent.child_by_field_name('body') and present is False:
                    return True
                alternatives = [c for c in parent.named_children
                                if c.type in ('else_clause', 'else_if_clause')]
                if len(alternatives) == 1 and node == alternatives[0] and node.type == 'else_clause' and present is True:
                    return True
        node = parent
    return False


def guarded_method(ref, member):
    """An immediate call of the exact method on the exact checked variable."""
    if ref.type not in ('member_call_expression', 'nullsafe_member_call_expression'):
        return False
    obj = ref.child_by_field_name('object')
    if not obj or obj.type != 'variable_name':
        return False
    body = ref.parent
    if body is None or body.type != 'expression_statement' or body.named_children != [ref]:
        return False
    parent = body.parent
    if parent and parent.type == 'compound_statement':
        if [c for c in parent.named_children if c.type != 'comment'] != [body]:
            return False
        body, parent = parent, parent.parent
    if not parent or parent.type not in ('if_statement', 'else_if_clause') or parent.child_by_field_name('body') != body:
        return False
    args = guard_call(parent, 'method_exists')
    if not args or len(args) != 2 or text(args[0]) != text(obj):
        return False
    literal = text(args[1])
    return bool(re.fullmatch(r"""['"][A-Za-z_][A-Za-z_0-9]*['"]""", literal)
                and literal[0] == literal[-1] and literal[1:-1].lower() + '()' == member.lower())


def scan(root, core):
    paths = list(files(root))
    if not paths:
        raise ValueError(f'Keine PHP-Quellen in {root}')
    test_paths, module_paths = [], []
    for path in paths:
        destination = test_paths if 'tests' in path.relative_to(root).parts[:-1] else module_paths
        destination.append(path)
    # Decide presence from independent declarations, with the same priority as
    # symbol lookup (core > module > test). Test-only evidence must not select
    # a production branch.
    module_types = local_declaration_types(module_paths)
    test_types = {**local_declaration_types(test_paths), **module_types}
    symbols = {**index(test_paths, core, test_types),
               **index(module_paths, core, module_types), **core}
    test_paths = set(test_paths)
    results = set()
    for path in paths:
        tree = parse(path)
        source = str(path.relative_to(root))
        local_types = test_types if path in test_paths else module_types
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
                if (kind == 'CONST' and guarded_constant(ref, raw, member)
                        or kind in ('CLASS', 'CONST', 'METHOD', 'UNRESOLVED') and
                        guarded_class_branch(ref, ns, aliases, core, local_types, kind, name, member)
                        or kind == 'METHOD' and guarded_method(ref, member)):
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
