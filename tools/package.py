"""Build the installable WordPress plugin ZIP using Python's standard library."""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED


def package():
    root = Path(__file__).resolve().parents[1]
    output = root / 'dist' / 'simple-hotel-booking.zip'
    files = [root / name for name in ('simple-hotel-booking.php', 'readme.txt', 'LICENSE.txt')]
    for directory in ('assets', 'widgets'):
        files.extend(path for path in (root / directory).rglob('*') if path.is_file())
    output.parent.mkdir(exist_ok=True)
    with ZipFile(output, 'w', ZIP_DEFLATED) as archive:
        for path in sorted(files):
            archive.write(path, 'simple-hotel-booking/' + path.relative_to(root).as_posix())
    with ZipFile(output) as archive:
        if archive.testzip() is not None:
            raise RuntimeError('ZIP integrity verification failed')
    print(output)


if __name__ == '__main__':
    package()
