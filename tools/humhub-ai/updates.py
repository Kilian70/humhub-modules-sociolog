#!/usr/bin/env python3
"""Track review obligations; never infer runtime compatibility from metadata."""
import argparse
import hashlib
import json
import os
from pathlib import Path
import re
import sys

STATUSES = {'offen', 'geprüft', 'angepasst', 'getestet', 'nicht betroffen'}
SHA = re.compile(r'[0-9a-f]{40}')


def read_json(path):
    value = json.loads(Path(path).read_text(encoding='utf-8'))
    if not isinstance(value, dict):
        raise ValueError(str(path) + ': JSON-Objekt erforderlich')
    return value


def digest(value):
    return hashlib.sha256(json.dumps(value, sort_keys=True, ensure_ascii=False,
                                     separators=(',', ':')).encode()).hexdigest()


def catalog(path):
    data = read_json(path)
    if data.get('schema_version') != 1 or not isinstance(data.get('changes'), list):
        raise ValueError('Ungültiger Änderungskatalog')
    seen = set()
    for change in data['changes']:
        if not isinstance(change, dict):
            raise ValueError('Änderung muss ein Objekt sein')
        for key in ('id', 'title', 'classification', 'source', 'source_ref'):
            if not isinstance(change.get(key), str) or not change[key].strip():
                raise ValueError('Änderung: Feld fehlt: ' + key)
        if change['id'] in seen or not re.fullmatch(r'[A-Z0-9][A-Z0-9-]+', change['id']):
            raise ValueError('Doppelte oder ungültige Änderungskennung')
        seen.add(change['id'])
        if change['classification'] not in {'confirmed', 'development', 'framework'}:
            raise ValueError('Ungültige Einstufung')
        if not change['source'].startswith('https://github.com/'):
            raise ValueError('Quelle muss ein GitHub-Link sein')
        for key in ('features', 'versions', 'checks'):
            if not isinstance(change.get(key), list) or not change[key] or any(
                    not isinstance(item, str) or not item.strip() for item in change[key]):
                raise ValueError('Änderung: ungültige Liste: ' + key)
    return data


def registry(path):
    data = read_json(path)
    if data.get('schema_version') != 1 or not isinstance(data.get('modules'), list):
        raise ValueError('Ungültiges Modulverzeichnis')
    seen = set()
    for item in data['modules']:
        if not isinstance(item, dict):
            raise ValueError('Modul muss ein Objekt sein')
        repo = item.get('repository', '')
        if not isinstance(repo, str) or not re.fullmatch(r'[\w.-]+/[\w.-]+', repo) or repo in seen:
            raise ValueError('Ungültiges oder doppeltes Modul-Repository')
        seen.add(repo)
        if not isinstance(item.get('module_id'), str) or not item['module_id']:
            raise ValueError('Modul-ID fehlt')
        features = item.get('features')
        if features is not None and (not isinstance(features, list) or
                any(not isinstance(feature, str) for feature in features)):
            raise ValueError('Modul: features muss Liste oder null sein')
    return data


def payload(framework):
    """The bundle whose exact bytes are tracked independently of a Git label."""
    framework = Path(framework)
    pairs = {f'docs/ai/{name}.md': f'docs/{name}.md'
             for name in ('REGELN', 'QUELLEN', 'VERSIONEN', 'PRUEFUNG', 'MARKETPLACE', 'DATENSCHUTZ', 'AKTUALISIERUNG')}
    pairs.update({
        'docs/ai/changes.json': 'changes/catalog.json',
        'tools/humhub-ai/updates.py': 'tools/updates.py',
        'tools/humhub-ai/check.py': 'tools/check.py',
        'tools/humhub-ai/api_check.py': 'tools/api_check.py',
        'tools/humhub-ai/package.py': 'tools/package.py',
        'docs/ai/TESTUMGEBUNG.txt': 'testumgebung/payload/GEMEINSAME-TESTREGELN.txt',
        '.github/workflows/humhub-ai.yml': 'module-template/.github/workflows/humhub-ai.yml',
        '.github/workflows/humhub-updates.yml': 'module-template/.github/workflows/humhub-updates.yml',
    })
    return {dest: (framework / source).read_text(encoding='utf-8')
            for dest, source in pairs.items()}


def bundle_digest(framework):
    return digest({'payload': payload(framework),
                   'agent_instructions': (Path(framework) / 'module-template/AGENTS.md').read_text(encoding='utf-8'),
                   'claude_instructions': (Path(framework) / 'module-template/CLAUDE.md').read_text(encoding='utf-8'),
                   'sync_tool': (Path(framework) / 'tools/sync.py').read_text(encoding='utf-8')})


def module_digest(root):
    """Bind recorded decisions to module code, independent of later Git commits."""
    root = Path(root)
    hashes = {}
    excluded = {'.git', 'vendor', 'node_modules', 'references', '__pycache__', '.humhub-ai-central'}
    for directory, dirs, files in os.walk(root, followlinks=False):
        dirs[:] = sorted(name for name in dirs if name not in excluded
                         and not (Path(directory) / name).is_symlink())
        for name in sorted(files):
            path = Path(directory) / name
            relative = path.relative_to(root).as_posix()
            if (path.is_symlink() or relative in {'AGENTS.md', 'CLAUDE.md', '.humhub-ai.json', '.humhub-ai-sync.json'}
                    or relative.startswith(('docs/ai/', 'tools/humhub-ai/', '.github/'))):
                continue
            hashes[relative] = hashlib.sha256(path.read_bytes()).hexdigest()
    return digest(hashes)


def obligations(root, changes):
    path = Path(root) / 'docs/ai/changes-status.json'
    data = read_json(path) if path.exists() else {'schema_version': 1, 'changes': {}}
    if data.get('schema_version') != 1 or not isinstance(data.get('changes'), dict):
        raise ValueError('Ungültiger Bearbeitungsstand')
    results = []
    code_revision = module_digest(root)
    for change in changes['changes']:
        response = data['changes'].get(change['id'], {})
        if not isinstance(response, dict) or response.get('status', 'offen') not in STATUSES:
            raise ValueError(change['id'] + ': ungültiger Status')
        status = response.get('status', 'offen')
        reason = ''
        if response.get('revision') != digest(change):
            status, reason = 'offen', 'neu oder geänderte Vorgabe'
        elif response.get('module_digest') != code_revision:
            status, reason = 'offen', 'Modulstand verändert oder noch nicht erfasst'
        elif status != 'offen' and (not isinstance(response.get('evidence'), str) or
                                   not response['evidence'].strip()):
            status, reason = 'offen', 'Beleg oder Begründung fehlt'
        # Only human-recorded evidence closes an obligation; it is not verified by this script.
        closed = status in {'getestet', 'nicht betroffen'}
        results.append({'id': change['id'], 'revision': digest(change),
                        'module_digest': code_revision,
                        'status': status, 'closed': closed, 'reason': reason})
    return results


def check(root, framework=None):
    root = Path(root)
    local = catalog(root / 'docs/ai/changes.json')
    messages = []
    sync_path = root / '.humhub-ai-sync.json'
    if not sync_path.exists():
        messages.append('Regelstand noch nicht erfasst: sync.py verwenden.')
    else:
        synced = read_json(sync_path)
        files = synced.get('files')
        if synced.get('schema_version') != 1 or not isinstance(files, dict) or not files:
            raise ValueError('Ungültiger Synchronisationsstand')
        for name, hashes in files.items():
            path = root / name
            if Path(name).is_absolute() or '..' in Path(name).parts or not isinstance(hashes, dict):
                raise ValueError('Ungültiger Pfad im Synchronisationsstand')
            if not path.is_file() or path.is_symlink() or hashlib.sha256(path.read_bytes()).hexdigest() != hashes.get('local_hash'):
                messages.append('Lokale Regeldatei verändert oder fehlt: ' + name)
    if framework:
        current = catalog(Path(framework) / 'changes/catalog.json')
        config = read_json(root / '.humhub-ai.json')
        if config.get('framework', {}).get('bundle_digest') != bundle_digest(framework):
            messages.append('Zentrale Regeln neuer oder lokal verändert: sync.py vergleichen.')
        local = current
    results = obligations(root, local)
    messages.extend(f"{r['id']}: {r['status']} {r['reason']}" for r in results if not r['closed'])
    return messages, results


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--root', type=Path, default=Path('.'))
    parser.add_argument('--framework', type=Path)
    parser.add_argument('--validate-central', action='store_true')
    parser.add_argument('--report-only', action='store_true',
                        help='Offene Aufgaben berichten; technische Fehler bleiben Fehler')
    args = parser.parse_args()
    try:
        if args.validate_central:
            catalog(args.root / 'changes/catalog.json')
            modules = registry(args.root / 'modules/registry.json')['modules']
            print(f'Katalog und {len(modules)} Modul-Einträge gültig; keine Modultests bestätigt.')
            return 0
        messages, results = check(args.root, args.framework)
        for result in results:
            print(json.dumps(result, ensure_ascii=False))
        for message in messages:
            print('OFFEN: ' + message)
        if messages and args.report_only:
            print(f'BERICHT: {len(messages)} offene Punkte; keine Kompatibilitätsfreigabe.')
            return 0
        return 2 if messages else 0
    except (OSError, ValueError, TypeError, AttributeError) as exc:
        print('FEHLER: ' + str(exc), file=sys.stderr)
        return 1


if __name__ == '__main__':
    sys.exit(main())
