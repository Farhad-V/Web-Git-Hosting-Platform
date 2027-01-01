"""Validate repository-relative Markdown inline links and image paths, including exact case."""
import re
import sys
import subprocess
from pathlib import Path
from urllib.parse import unquote, urlsplit

ROOT = Path(__file__).resolve().parents[2]


def destinations(markdown):
    # Fenced code is explanatory text, not navigation.
    markdown = re.sub(r'^ {0,3}(`{3,}|~{3,}).*?^ {0,3}\1[ \t]*$', '', markdown, flags=re.M | re.S)
    for match in re.finditer(r'\]\(', markdown):
        start = match.end()
        if markdown[start:start + 1] == '<':
            end = markdown.find('>', start + 1)
            if end != -1:
                yield markdown[start + 1:end]
            continue
        depth = 1
        for end in range(start, len(markdown)):
            char = markdown[end]
            if char == '\n':
                break
            if char == '(':
                depth += 1
            elif char == ')':
                depth -= 1
                if depth == 0:
                    destination = markdown[start:end].strip()
                    # Optional Markdown link title after an otherwise whitespace-free path.
                    yield re.split(r'\s+["\']', destination, maxsplit=1)[0]
                    break


def exact_path(document, destination):
    current = document.parent
    for part in Path(destination).parts:
        if part == '..':
            current = current.parent
        elif part not in ('', '.'):
            if not current.is_dir() or part not in {child.name for child in current.iterdir()}:
                return None
            current = current / part
    return current if current.is_relative_to(ROOT) and current.exists() else None


def anchors(markdown):
    used = set()
    for title in re.findall(r'^ {0,3}#{1,6}\s+(.+?)\s*#*\s*$', markdown, re.M):
        slug = re.sub(r'[^\w\- ]', '', title.lower()).replace(' ', '-')
        original, n = slug, 1
        while slug in used:
            slug = f'{original}-{n}'
            n += 1
        used.add(slug)
    used.update(re.findall(r'<(?:a|span)\s+(?:id|name)=["\']([^"\']+)', markdown))
    return used


def main():
    count, errors = 0, []
    tracked = subprocess.check_output(['git', 'ls-files', '-z', '*.md'], cwd=ROOT).decode().split('\0')
    documents = sorted({ROOT / file for file in tracked if file} | set((ROOT / 'docs').rglob('*.md')))
    for document in documents:
        for destination in destinations(document.read_text(encoding='utf-8')):
            if not destination or destination.startswith('//'):
                continue
            url = urlsplit(destination)
            if url.scheme or url.netloc:
                continue
            if url.path.startswith('/'):
                continue  # runtime or web-root URL, not a local repository-relative link
            count += 1
            target = exact_path(document, unquote(url.path)) if url.path else document
            if target is None:
                errors.append(f'{document.relative_to(ROOT)}: missing or wrong-case {destination}')
            elif url.fragment and target.is_file() and target.suffix.lower() == '.md':
                if unquote(url.fragment) not in anchors(target.read_text(encoding='utf-8')):
                    errors.append(f'{document.relative_to(ROOT)}: unknown anchor {destination}')
    if errors:
        print('\n'.join(errors), file=sys.stderr)
        return 1
    print(f'Validated {count} local paths and Markdown anchors in {len(documents)} documents.')
    return 0


if __name__ == '__main__':
    sys.exit(main())
