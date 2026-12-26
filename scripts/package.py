"""Reproducible, allowlisted standalone distribution."""
from hashlib import sha256
from pathlib import Path
from zipfile import ZipFile, ZipInfo

FILES = ('LICENSE', 'README.md', 'README.de.md', 'composer.json', 'bin/mask.php',
         'src/Masker.php', 'tests/run.php', 'examples/support.csv', 'examples/reordered.csv')
NAME = 'Support-Export-Masker-0.1.0.zip'


def build():
    out = Path('out')
    out.mkdir(exist_ok=True)
    file = out / NAME
    with ZipFile(file, 'w') as archive:
        for name in FILES:
            entry = ZipInfo(name, (2026, 12, 26, 0, 0, 0))
            entry.create_system = 3
            entry.external_attr = (0o100755 if name.startswith('bin/') else 0o100644) << 16
            archive.writestr(entry, Path(name).read_bytes())
    with ZipFile(file) as archive:
        assert archive.testzip() is None and tuple(archive.namelist()) == FILES
        for name in FILES:
            assert archive.read(name) == Path(name).read_bytes()
    digest = sha256(file.read_bytes()).hexdigest()
    (out / 'SHA256SUMS').write_text(f'{digest}  {NAME}\n')
    print(digest)


if __name__ == '__main__':
    build()
