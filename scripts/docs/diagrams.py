"""Render and verify the checked-in PlantUML documentation catalog."""
import argparse
import base64
import hashlib
import json
import os
import re
import subprocess
import shutil
import tempfile
import xml.etree.ElementTree as ET
import zlib
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
MANIFEST = ROOT / 'docs/SDLC/04-System-Design/Diagrams/Catalog/manifest.json'

def digest(path):
    return hashlib.sha256(path.read_bytes()).hexdigest()

def resolve(relative):
    path = (ROOT / relative).resolve()
    if not path.is_relative_to(ROOT / 'docs'):
        raise ValueError('Diagram path outside docs: ' + relative)
    return path

def normalized_source(text):
    """Match the pinned PlantUML renderer's metadata representation."""
    lines = text.strip().splitlines()
    if lines and re.fullmatch(r'1\.\d{4}\.\d+', lines[-1]):
        lines.pop()
    while lines and not lines[-1].strip():
        lines.pop()
    if lines and lines[0].startswith('@start') and lines[-1].startswith('@end'):
        lines = lines[1:-1]
    # PlantUML 1.2026.10 renders the en dash as ASCII hyphen in two preprocessed diagrams.
    return '\n'.join(lines).strip().replace('–', '-')


def verify_embedded_source(svg, source, relative):
    match = re.search(r'<\?plantuml-src ([^?]+)\?>', svg)
    if not match:
        raise ValueError('Missing embedded PlantUML source: ' + relative)
    encoded = match.group(1).translate(str.maketrans(
        '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz-_',
        'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/'))
    decoded = zlib.decompress(base64.b64decode(encoded + '=' * (-len(encoded) % 4)), -15).decode('utf-8')
    if normalized_source(decoded) != normalized_source(source):
        raise ValueError('Stale SVG source metadata; regenerate: ' + relative)


def verify(records, hashes=True):
    seen = set()
    for item in records:
        source, image, document = (resolve(item[key]) for key in ('source', 'image', 'document'))
        if source in seen:
            raise ValueError('Duplicate source: ' + item['source'])
        seen.add(source)
        text = source.read_text(encoding='utf-8').strip()
        if not any(text.startswith(start) and text.endswith(end) for start, end in
                   (('@startuml', '@enduml'), ('@startsalt', '@endsalt'))):
            raise ValueError('Invalid source boundaries: ' + item['source'])
        svg = image.read_text(encoding='utf-8')
        verify_embedded_source(svg, text, item['image'])
        xml = ET.fromstring(svg)
        if xml.tag != '{http://www.w3.org/2000/svg}svg':
            raise ValueError('Invalid SVG: ' + item['image'])
        if any(marker in svg for marker in ('Syntax Error', 'An error has occured', 'java.lang.StringIndexOutOfBoundsException')):
            raise ValueError('PlantUML error preview: ' + item['image'])
        doc = document.read_text(encoding='utf-8')
        for path in (source, image):
            relative = os.path.relpath(path, document.parent).replace('\\', '/')
            if '](' + relative + ')' not in doc:
                raise ValueError('Missing document link: ' + relative)
        if hashes:
            for key, path in (('source_sha256', source), ('image_sha256', image)):
                if item.get(key) != digest(path):
                    raise ValueError('Changed diagram; regenerate and verify: ' + str(path))
    actual = {path.resolve() for path in (ROOT / 'docs').rglob('*.puml')}
    if actual != seen:
        raise ValueError('Catalog source coverage mismatch')
    if list((ROOT / 'docs').rglob('*.mmd')):
        raise ValueError('Superseded Mermaid sources remain')
    for document in (ROOT / 'docs').rglob('*.md'):
        if '```mermaid' in document.read_text(encoding='utf-8'):
            raise ValueError('Unconverted Mermaid block: ' + str(document))

def compile_isolated(records, jar):
    """Render every source away from the worktree and validate every generated SVG."""
    with tempfile.TemporaryDirectory(prefix='gitforge-plantuml-') as temporary:
        root = Path(temporary)
        for record in records:
            destination = root / record['source']
            destination.parent.mkdir(parents=True, exist_ok=True)
            shutil.copyfile(resolve(record['source']), destination)
        subprocess.run(['java', '-Djava.awt.headless=true', '-jar', str(jar.resolve()),
                        '--svg', '--no-error-image', '-charset', 'UTF-8',
                        'docs/**/*.puml'], cwd=root, check=True)
        for record in records:
            image = root / record['source']
            svg = image.with_suffix('.svg').read_text(encoding='utf-8')
            if ET.fromstring(svg).tag != '{http://www.w3.org/2000/svg}svg':
                raise ValueError('Invalid compiled SVG: ' + record['source'])
            verify_embedded_source(svg, (root / record['source']).read_text(encoding='utf-8'), record['source'])
        print(f'Compiled and validated {len(records)} fresh SVGs in temporary storage.')


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--render', action='store_true')
    parser.add_argument('--verify', action='store_true')
    parser.add_argument('--compile', action='store_true')
    parser.add_argument('--jar', type=Path)
    args = parser.parse_args()
    records = json.loads(MANIFEST.read_text(encoding='utf-8'))
    if args.render:
        if not args.jar or not args.jar.is_file():
            parser.error('--render requires an existing official PlantUML --jar')
        subprocess.run(['java', '-Djava.awt.headless=true', '-jar', str(args.jar.resolve()),
                        '-tsvg', '-charset', 'UTF-8', 'docs/**/*.puml'], cwd=ROOT, check=True)
        for item in records:
            image = resolve(item['image'])
            image.write_bytes(image.read_bytes().replace(b'\r\n', b'\n'))
        verify(records, hashes=False)
        for item in records:
            item['source_sha256'] = digest(resolve(item['source']))
            item['image_sha256'] = digest(resolve(item['image']))
        MANIFEST.write_text(json.dumps(records, indent=2) + '\n', encoding='utf-8', newline='')
    verify(records)
    if args.compile:
        if not args.jar or not args.jar.is_file():
            parser.error('--compile requires an existing official PlantUML --jar')
        compile_isolated(records, args.jar)
    print(f'Verified {len(records)} PlantUML sources, SVG previews, hashes, and document references.')

if __name__ == '__main__':
    main()
