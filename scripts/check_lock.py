"""Refuse a different repository or version before installing code."""
import json
from pathlib import Path
import re
import sys


def check(lock, sha):
    name = 'dasta-gmbh/support-export-masker'
    repo = 'dasta-gmbh/support-export-masker'
    packages = lock['packages']
    if not re.fullmatch('[0-9a-f]{40}', sha) or len(packages) != 1 or lock.get('packages-dev'):
        raise ValueError('Unexpected commit or dependencies')
    package = packages[0]
    source, dist = package['source'], package['dist']
    if (package['name'] != name or package['version'] not in ('v0.1.0', '0.1.0')
            or package['homepage'] != 'https://www.dasta-gmbh.de/en/insights/text-privacy-check/#support-export-masker'
            or package['license'] != ['Apache-2.0'] or package['require'] != {'php': '^8.2'}
            or package['type'] != 'library' or source['type'] != 'git' or dist['type'] != 'zip'
            or source['reference'] != sha or dist['reference'] != sha
            or source['url'].lower() not in (f'https://github.com/{repo}', f'https://github.com/{repo}.git')
            or dist['url'].lower() != f'https://api.github.com/repos/{repo}/zipball/{sha}'
            or package['autoload'] != {'psr-4': {'Dasta\\SupportExportMasker\\': 'src/'}}
            or package['bin'] != ['bin/mask.php']):
        raise ValueError('Unexpected Packagist release metadata')


if __name__ == '__main__':
    check(json.loads(Path('composer.lock').read_text()), sys.argv[1])
    print('PASS stable version, source, dist and commit')
