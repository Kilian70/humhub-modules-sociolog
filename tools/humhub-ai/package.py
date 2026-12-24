"""Create or inspect a HumHub release ZIP without executing module code."""
import argparse
import json
from pathlib import Path
import re
import shutil
import stat
import sys
import tempfile
from zipfile import BadZipFile, ZIP_DEFLATED, ZipFile

EXCLUDE = set("""
.git .github .gitlab .idea .vscode .claude .agents .codex .cursor .cursorrules
.gitignore .gitattributes .ds_store __macosx thumbs.db agents.md claude.md
.humhub-ai.json node_modules __pycache__ coverage .pytest_cache .phpunit.cache
tests test-output .gitlab-ci.yml .phpunit.result.cache phpunit.xml phpunit.xml.dist
""".split())


def excluded(path):
    parts = path.lower().split('/')
    return (any(p in EXCLUDE or p.startswith(('.env', '._', '.humhub-ai')) or
                p.endswith(('.zip', '.log', '.pyc', '.sql', '.bak')) for p in parts)
            or '/'.join(parts[:2]) in ('docs/ai', 'tools/humhub-ai')
            or parts[0] in ('build', 'dist', 'vendor-bin'))


def require(ok, rule, detail):
    if not ok:
        raise ValueError(f'MG-STRUCT-{rule:02}: {detail}')


def inspect_zip(path, module, version, marketplace=False, events=False, tables=False):
    require(re.fullmatch(r'[A-Za-z0-9][A-Za-z0-9_-]*', module), 2, 'Modul-ID ungültig')
    require(re.fullmatch(r'[0-9]+\.[0-9]+\.[0-9]+', version), 2, 'Version X.Y.Z erwartet')
    warnings = []
    files, seen = {}, set()
    with ZipFile(path) as archive:
        for entry in archive.infolist():
            name = entry.filename
            parts = name.removesuffix('/').split('/')
            require(name == entry.orig_filename and name.startswith(module + '/') and
                    not any(p in ('', '.', '..') or '\\' in p or ':' in p for p in parts)
                    and not stat.S_ISLNK(entry.external_attr >> 16), 1, name)
            key = '/'.join(parts).casefold()
            require(key not in seen, 1, 'Doppelter Pfad ' + name)
            seen.add(key)
            relative = '/'.join(parts[1:])
            require(not excluded(relative), 5, name)
            if not entry.is_dir():
                files[relative] = entry

        def read(filename, rule):
            require(filename in files and 0 < files[filename].file_size <= 8 * 1024**2,
                    rule, filename + ' fehlt, leer oder über 8 MiB')
            return archive.read(files[filename]).decode('utf-8-sig')

        def invalid_constant(value):
            raise ValueError('Ungültiger JSON-Wert: ' + value)

        def metadata(filename, rule):
            try:
                value = json.loads(read(filename, rule), parse_constant=invalid_constant)
            except ValueError as exc:
                raise ValueError(f'MG-STRUCT-{rule:02}: {filename} ungültig') from exc
            require(isinstance(value, dict), rule, filename)
            return value

        data = metadata('module.json', 2)
        require(data.get('id') == module and data.get('version') == version, 2, 'ID oder Uploadversion')
        for field in ('name', 'description'):
            require(isinstance(data.get(field), str) and data[field].strip(), 2, field)
        core = data.get('humhub')
        require(isinstance(core, dict) and isinstance(core.get('minVersion'), str)
                and core['minVersion'].strip(), 2, 'humhub.minVersion')
        for filename in ['Module.php', 'config.php'] + (['Events.php'] if events else []):
            require(filename in files and files[filename].file_size, 3, filename)
        if tables:
            require('migrations/uninstall.php' in files and files['migrations/uninstall.php'].file_size,
                    4, 'migrations/uninstall.php fehlt')
        if any(f.startswith('vendor/') for f in files):
            composer = metadata('composer.json', 6)
            lock = metadata('composer.lock', 6)
            require(isinstance(composer.get('require'), dict) and composer['require']
                    and isinstance(lock.get('packages'), list) and lock['packages']
                    and isinstance(lock.get('packages-dev', []), list), 6, 'Laufzeitabhängigkeiten fehlen')
            for dep in lock.get('packages-dev', []):
                require(isinstance(dep, dict) and isinstance(dep.get('name'), str), 6, 'packages-dev')
                require(not any(f.startswith('vendor/' + dep['name'] + '/') for f in files),
                        6, 'Entwicklungsabhängigkeit ' + dep['name'])
            warnings.append('MG-STRUCT-06: Laufzeitbedarf und Überschneidungen mit dem Kern prüfen.')
        for doc in ('docs/README.md', 'docs/CHANGELOG.md'):
            if marketplace:
                require(read(doc, 8).strip(), 8, doc)
        if marketplace:
            log = read('docs/CHANGELOG.md', 7)
            if not re.search(r'(?m)^\s*#*\s*(?:Version\s+)?\[?v?' + re.escape(version)
                             + r'(?=\]|\s|$)', log, re.I):
                warnings.append('MG-STRUCT-07: Kein eindeutiger Eintrag für ' + version)
        require(archive.testzip() is None, 1, 'CRC-Prüfung fehlgeschlagen')
    return warnings


def build(root, output, *args):
    root, output = Path(root).resolve(), Path(output).absolute()
    if not root.is_dir() or root in output.resolve().parents or output.suffix.lower() != '.zip':
        raise ValueError('Modulordner und externes ZIP-Ziel erforderlich')
    with tempfile.TemporaryFile() as temp:
        with ZipFile(temp, 'w', ZIP_DEFLATED) as archive:
            def add(folder):
                for item in sorted(folder.iterdir()):
                    rel = item.relative_to(root).as_posix()
                    if excluded(rel):
                        continue
                    if item.is_symlink():
                        raise ValueError('Symlink: ' + rel)
                    if item.is_dir():
                        add(item)
                    elif item.is_file():
                        archive.write(item, args[0] + '/' + rel)
                    else:
                        raise ValueError('Keine reguläre Datei: ' + rel)
            add(root)
        warnings = inspect_zip(temp, *args)
        temp.seek(0)
        with output.open('xb') as dest:
            shutil.copyfileobj(temp, dest)
    return warnings


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('action', choices=['build', 'check'])
    parser.add_argument('zip', type=Path)
    parser.add_argument('--root', type=Path, default=Path('.'))
    parser.add_argument('--id', required=True)
    parser.add_argument('--version', required=True)
    parser.add_argument('--profile', default='private', choices=['private', 'marketplace'],
                        help='Standard: private. Marketplace nur auf ausdrücklichen Wunsch.')
    for name in ('events', 'tables'):
        parser.add_argument('--' + name, required=True, choices=['yes', 'no'])
    args = parser.parse_args()
    options = (args.id, args.version, args.profile == 'marketplace',
               args.events == 'yes', args.tables == 'yes')
    try:
        warnings = (build(args.root, args.zip, *options) if args.action == 'build'
                    else inspect_zip(args.zip, *options))
    except (ValueError, OSError, BadZipFile, RuntimeError, TypeError) as exc:
        print('Abbruch:', exc, file=sys.stderr)
        return 1
    for warning in warnings:
        print('Hinweis:', warning)
    print(f'ZIP-Struktur geprüft ({args.profile}). Inhalt, Ereignisse und Tabellenbereinigung manuell prüfen.')
    return 0


if __name__ == '__main__':
    sys.exit(main())
