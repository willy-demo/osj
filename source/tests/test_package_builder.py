#!/usr/bin/env python3
"""Regression tests for the secure, reproducible Joomla template ZIP builder."""
import hashlib
import importlib.util
import sys
import tempfile
import zipfile
from pathlib import Path

root = Path(__file__).resolve().parents[1]
builder_path = root / 'tools' / 'build_template_package.py'
spec = importlib.util.spec_from_file_location('ourspace_package_builder', builder_path)
builder = importlib.util.module_from_spec(spec)
sys.modules[spec.name] = builder
spec.loader.exec_module(builder)

# Manifest paths must be safe on both POSIX and Windows extraction targets.
for unsafe in ('', '../outside', 'src/../../outside', '/absolute', r'src\\escape', 'C:/escape', 'src/./file.php'):
    try:
        builder._manifest_path(unsafe, 'test')
    except ValueError:
        pass
    else:
        raise AssertionError(f'Unsafe path accepted: {unsafe!r}')
assert builder._manifest_path('src/ArticlePresentation.php', 'test').as_posix() == 'src/ArticlePresentation.php'

with tempfile.TemporaryDirectory() as temp:
    first = Path(temp) / 'first.zip'
    second = Path(temp) / 'second.zip'
    count1, digest1 = builder.build(first)
    count2, digest2 = builder.build(second)
    assert count1 == count2
    assert digest1 == digest2
    assert first.read_bytes() == second.read_bytes(), 'Package output is not reproducible'
    with zipfile.ZipFile(first) as archive:
        names = set(archive.namelist())
        assert 'templateDetails.xml' in names
        assert 'index.php' in names
        assert 'html/com_content/article/default.php' in names
        assert 'src/ArticlePresentation.php' in names
        assert 'media/css/base.css' in names
        assert 'language/zh-CN/tpl_ourspace.ini' in names
        assert not any(name.startswith(('tests/', 'docs/', 'tools/')) for name in names)
        assert len(names) == len(archive.namelist())
        assert all(item.date_time == (2020, 1, 1, 0, 0, 0) for item in archive.infolist())
    assert len(hashlib.sha256(first.read_bytes()).hexdigest()) == 64
    print(f'PASS: secure reproducible install ZIP ({len(names)} files), SHA-256 {digest1}')
