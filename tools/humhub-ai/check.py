#!/usr/bin/env python3
"""Basic module/configuration validation. Does not certify security or compatibility."""
import argparse
import json
import os
from pathlib import Path
import re
import shutil
import subprocess
import sys

EXCLUDED = {'.git', 'vendor', 'node_modules', 'references', '__pycache__'}
VERSION = re.compile(
    r'^(?P<major>[0-9]+)\.(?P<minor>[0-9]+)'
    r'(?:\.(?P<patch>[0-9]+)'
    r'(?:-(?P<prerelease>[0-9A-Za-z-]+(?:\.[0-9A-Za-z-]+)*))?'
    r'(?:\+(?P<build>[0-9A-Za-z-]+(?:\.[0-9A-Za-z-]+)*))?)?$'
)
MODULE_VERSION = re.compile(r'^[0-9]+\.[0-9]+\.[0-9]+$')
PHP_NON_CODE = re.compile(
    r'<<<[ \t]*[\'\"]?(?P<label>[A-Za-z_]\w*)[\'\"]?[^\n]*\n'
    r'.*?^[ \t]*(?P=label)\b;?'
    r'|/\*.*?\*/|//[^\n]*|\#(?!\[)[^\n]*'
    r"|'(?:\\.|[^'\\])*'|\"(?:\\.|[^\"\\])*\"|`(?:\\.|[^`\\])*`",
    re.DOTALL | re.MULTILINE,
)
PHP_NAME = r'\\?[A-Za-z_][A-Za-z_0-9]*(?:\\[A-Za-z_][A-Za-z_0-9]*)*'


def php_review_hints(content, relative_path):
    """Lexical review prompts only: no PHP execution, ACL or inheritance proof."""
    def blank(match):
        value = match.group()
        # Keep this configuration key so array-based CSRF settings are visible too.
        if value in ("'enableCsrfValidation'", '"enableCsrfValidation"'):
            return ' ' + 'enableCsrfValidation' + ' '
        return re.sub(r'[^\n]', ' ', value)

    code = PHP_NON_CODE.sub(blank, content)
    namespace = re.search(r'\bnamespace\s+(' + PHP_NAME + r')\s*[;{]', code)
    namespace = namespace.group(1).strip('\\') if namespace else ''
    imports = {}
    for match in re.finditer(r'\buse\s+([^;]+);', code):
        statement = match.group(1).strip()
        if '{' in statement:
            prefix, group = statement.split('{', 1)
            if not group.rstrip().endswith('}'):
                continue
            entries = [prefix.strip() + entry.strip() for entry in group.rstrip()[:-1].split(',')]
        else:
            entries = statement.split(',')
        for entry in entries:
            imported = re.fullmatch(r'\s*(' + PHP_NAME + r')(?:\s+as\s+(\w+))?\s*', entry,
                                    re.IGNORECASE)
            if imported:
                name = imported.group(1).lstrip('\\')
                imports[(imported.group(2) or name.split('\\')[-1]).lower()] = name

    def resolve(name):
        if name.startswith('\\'):
            return name[1:].lower()
        parts = name.split('\\')
        if parts[0].lower() == 'namespace':
            return '\\'.join([namespace] + parts[1:]).strip('\\').lower()
        if parts[0].lower() in imports:
            return '\\'.join([imports[parts[0].lower()]] + parts[1:]).lower()
        return '\\'.join(filter(None, [namespace, name])).lower()

    hints = []

    def report(identifier, position, message):
        line = content.count('\n', 0, position) + 1
        hints.append(f'{relative_path}:{line}: [{identifier}] {message}')

    for usage in re.finditer(r'(?<![\w\\])(' + PHP_NAME + r')\s*::\s*USERGROUP_ADMIN\b', code):
        if resolve(usage.group(1)) == r'humhub\modules\user\models\user':
            report('HH-API-USERGROUP', usage.start(),
                   'User::USERGROUP_ADMIN fehlt in HumHub 1.19.5. Zielversion und beabsichtigte Berechtigung prüfen.')

    csrf = re.search(r'\benableCsrfValidation\s*(?:=>|=)\s*false\b', code)
    if csrf:
        report('HH-CSRF', csrf.start(), 'Deaktivierten CSRF-Schutz prüfen; Ausnahme begründen '
               'und die eigene Authentifizierung des Endpunkts testen.')
    yii_bases = {'yii\\web\\controller', 'yii\\db\\migration', 'yii\\base\\module'}
    for match in re.finditer(r'\bclass\s+(\w+)\s+extends\s+(' + PHP_NAME + r')', code):
        class_name, parent_name = match.groups()
        parent = resolve(parent_name)
        if parent in yii_bases:
            report('HH-YII-BASE', match.start(), 'Passende HumHub-Basisklasse prüfen: '
                   + parent_name + '. Der Treffer allein beweist keine Sicherheitslücke.')
        if parent == 'yii\\db\\activerecord':
            report('HH-MODEL-BASE', match.start(), 'Direktes Yii-ActiveRecord: gewöhnliches '
                   'HumHub-Datenmodell, ContentActiveRecord oder ContentAddonActiveRecord '
                   'anhand des fachlichen Zwecks unterscheiden; nicht pauschal ersetzen.')
        admin_like = (class_name.lower() == 'admincontroller'
                      or 'admin' in namespace.lower().split('\\')
                      or 'admin' in Path(relative_path).parts[:-1])
        if (admin_like and class_name.lower().endswith('controller')
                and parent != 'humhub\\modules\\admin\\components\\controller'):
            report('HH-ADMIN-BASE', match.start(), 'Admin-ähnlicher Controller: Admin-Basisklasse '
                   'und vollständige Vererbung/Zugriffsregeln prüfen; direkte URL-Aufrufe '
                   'als Gast und normales Mitglied testen.')
    # An unused import still deserves the existing base-class review prompt.
    if (any(name.lower() in yii_bases for name in imports.values())
            and not any('[HH-YII-BASE]' in hint for hint in hints)):
        imported = re.search(r'\buse\s+', code)
        report('HH-YII-BASE', imported.start(), 'Importierte Yii-Klasse: passende '
               'HumHub-Basisklasse prüfen; Import ist kein Vererbungs- oder Fehlernachweis.')
    if re.search(r'\bclass\s+\w*Controller\b', code, re.IGNORECASE):
        override = re.search(r'\bfunction\s+(beforeAction|behaviors|getAccessRules|init)\s*\(',
                             code, re.IGNORECASE)
        if override:
            report('HH-ACCESS-OVERRIDE', override.start(), 'Controller-Erweiterung '
                   + override.group(1) + '(): Elternverhalten, effektive ACL/Gates und '
                   'CSRF prüfen. Der Hinweis bewertet keinen vorhandenen parent-Aufruf.')
        webhook = re.search(r'\b(?:class\s+\w*(?:Webhook|Callback)\w*Controller'
                            r'|function\s+action\w*(?:Webhook|Callback)\w*\s*\()', code,
                            re.IGNORECASE)
        if webhook or re.search(r'webhook|callback', str(relative_path), re.IGNORECASE):
            report('HH-WEBHOOK', webhook.start() if webhook else 0, 'Möglicher externer '
                   'Endpunkt: Ausnahme dokumentieren, anbieterspezifische Absenderprüfung '
                   'und Ablehnung ungültiger Requests testen; Wiederholungen berücksichtigen.')
    return hints


def version(value, *, require_patch=False):
    """Return a precedence key; keep X.Y shorthand for existing version bounds.

    Prerelease identifiers follow SemVer precedence (numeric before textual,
    shorter before longer, and every prerelease before the stable release).
    Build metadata does not affect precedence.
    """
    match = VERSION.fullmatch(value) if isinstance(value, str) else None
    if not match:
        raise ValueError('Ungültige Version: ' + repr(value))
    if require_patch and match.group('patch') is None:
        raise ValueError('Zielversion muss X.Y.Z mit optionalem Vorabversionssuffix sein')
    prerelease = match.group('prerelease')
    identifiers = []
    if prerelease is not None:
        for part in prerelease.split('.'):
            if part.isdigit():
                if len(part) > 1 and part.startswith('0'):
                    raise ValueError('Ungültige Vorabversion: ' + repr(value))
                identifiers.append((0, int(part)))
            else:
                identifiers.append((1, part))
    return (
        int(match.group('major')), int(match.group('minor')),
        int(match.group('patch') or 0), prerelease is None, tuple(identifiers),
    )


def load_object(path, errors):
    try:
        data = json.loads(path.read_text(encoding='utf-8'))
        if not isinstance(data, dict):
            raise ValueError('JSON muss ein Objekt sein')
        return data
    except (OSError, UnicodeError, ValueError) as exc:
        errors.append(str(path.name) + ': ' + str(exc))
        return {}


def php_files(root):
    for directory, dirs, files in os.walk(root, followlinks=False):
        dirs[:] = sorted(d for d in dirs if d not in EXCLUDED
                         and not (Path(directory) / d).is_symlink())
        for name in sorted(files):
            path = Path(directory) / name
            if name.endswith('.php') and not path.is_symlink():
                yield path


def check(root, metadata_only=False):
    root = Path(root).resolve()
    errors, warnings = [], []
    if not root.is_dir():
        return ['Modulverzeichnis fehlt: ' + str(root)], warnings
    config = load_object(root / '.humhub-ai.json', errors)
    module = load_object(root / 'module.json', errors)
    if type(config.get('schema_version')) is not int or config.get('schema_version') != 1:
        errors.append('.humhub-ai.json: schema_version muss 1 sein.')
    module_id = config.get('module_id')
    if not isinstance(module_id, str) or not re.fullmatch(r'[a-z0-9][a-z0-9_-]*', module_id):
        errors.append('.humhub-ai.json: gültige module_id fehlt.')
    if module.get('id') != module_id:
        errors.append('module.json: id stimmt nicht mit module_id überein.')
    for key in ('id', 'name', 'description', 'version'):
        if not isinstance(module.get(key), str) or not module[key].strip():
            errors.append('module.json: Feld ' + key + ' fehlt oder ist leer.')
    try:
        if not isinstance(module.get('version'), str) or not MODULE_VERSION.fullmatch(module['version']):
            raise ValueError('Modulversion muss X.Y.Z sein')
        version(module.get('version'))
    except (ValueError, AttributeError):
        errors.append('module.json: version muss eine numerische X.Y.Z-Version sein.')
    for name in ('Module.php', 'config.php', 'AGENTS.md', 'CLAUDE.md',
                 'docs/ai/DATENSCHUTZ.md', 'docs/ai/REGELN.md', 'docs/ai/PROJEKT.md', 'docs/ai/REVIEW.md',
                 '.github/workflows/humhub-ai.yml'):
        if not (root / name).is_file() or (root / name).is_symlink():
            errors.append('Erforderliche reguläre Datei fehlt: ' + name)
    bounds = module.get('humhub')
    minimum = maximum = None
    if not isinstance(bounds, dict):
        errors.append('module.json: humhub.minVersion für dieses Regelwerk erforderlich.')
    else:
        try:
            minimum = version(bounds.get('minVersion'))
            if 'maxVersion' in bounds:
                maximum = version(bounds['maxVersion'])
            if maximum is not None and minimum > maximum:
                errors.append('module.json: minVersion liegt über maxVersion.')
        except ValueError as exc:
            errors.append('module.json: ' + str(exc))
    targets = config.get('targets')
    if not isinstance(targets, list) or not targets:
        errors.append('.humhub-ai.json: mindestens eine konkrete HumHub-Zielversion angeben.')
        targets = []
    seen = set()
    for target in targets:
        if not isinstance(target, dict):
            errors.append('targets: jeder Eintrag muss ein Objekt sein.')
            continue
        try:
            target_version = version(target.get('humhub_version'), require_patch=True)
            if target_version in seen:
                errors.append('targets: doppelte HumHub-Zielversion.')
            seen.add(target_version)
            if minimum and target_version < minimum:
                errors.append('Zielversion liegt unter humhub.minVersion.')
            if maximum and target_version > maximum:
                errors.append('Zielversion liegt über humhub.maxVersion.')
        except ValueError as exc:
            errors.append('targets: ' + str(exc))
        commit = target.get('core_commit')
        if not isinstance(commit, str) or not re.fullmatch(r'[a-fA-F0-9]{40}', commit):
            errors.append('targets: vollständiger 40-stelliger core_commit fehlt.')
    php_versions = config.get('php_versions')
    if (not isinstance(php_versions, list) or not php_versions
            or any(not isinstance(v, str) or not re.fullmatch(r'[0-9]+\.[0-9]+', v)
                   for v in php_versions)):
        errors.append('.humhub-ai.json: php_versions muss eine Liste von X.Y-Versionen sein.')
    files = list(php_files(root))
    if not files:
        errors.append('Keine PHP-Dateien im Modul gefunden.')
    for path in files:
        try:
            content = path.read_text(encoding='utf-8')
            warnings.extend(php_review_hints(content, path.relative_to(root)))
        except (OSError, UnicodeError) as exc:
            errors.append(str(path.relative_to(root)) + ': nicht lesbar: ' + str(exc))
    if not metadata_only:
        php = shutil.which('php')
        if not php:
            errors.append('PHP CLI fehlt; Syntaxprüfung konnte nicht ausgeführt werden.')
        else:
            for path in files:
                try:
                    result = subprocess.run([php, '-n', '-l', str(path)], capture_output=True,
                                            text=True, errors='replace', timeout=30)
                    if result.returncode:
                        errors.append('PHP-Syntax: ' + str(path.relative_to(root)) + '\n'
                                      + result.stdout + result.stderr)
                except (OSError, subprocess.TimeoutExpired) as exc:
                    errors.append('PHP-Prüfung fehlgeschlagen: ' + str(exc))
    warnings.append('Basisprüfung bestätigt weder Zugriffsrechte noch HumHub-Runtime-Kompatibilität. '
                    'Kernreferenzen wurden nicht online verifiziert.')
    return errors, warnings


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--root', type=Path, default=Path('.'))
    parser.add_argument('--metadata-only', action='store_true',
                        help='PHP-Syntax auslassen; im GitHub-Workflow separat geprüft')
    args = parser.parse_args()
    errors, warnings = check(args.root, args.metadata_only)
    for warning in warnings:
        print('HINWEIS: ' + warning)
    for error in errors:
        print('FEHLER: ' + error, file=sys.stderr)
    print('Basisprüfung fehlgeschlagen.' if errors else 'Basisprüfung erfolgreich.')
    return 1 if errors else 0


if __name__ == '__main__':
    sys.exit(main())
