#!/usr/bin/env python3
"""Build a Joomla-installable Our Space template ZIP from templateDetails.xml."""
from __future__ import annotations

import argparse
import hashlib
import os
import stat
import tempfile
import xml.etree.ElementTree as ET
import zipfile
from pathlib import Path, PurePosixPath

ROOT = Path(__file__).resolve().parents[1]


def _manifest_path(raw: str, context: str) -> Path:
    """Validate a manifest path using Joomla's POSIX-style archive semantics."""
    value = (raw or "").strip()
    posix = PurePosixPath(value)
    if (
        not value
        or "\\" in value
        or "\x00" in value
        or posix.is_absolute()
        or any(part in ("", ".", "..") for part in value.split("/"))
        or ":" in value
    ):
        raise ValueError(f"Unsafe {context} path: {value!r}")
    return Path(*posix.parts)


def _add_file(files: set[Path], rel: Path) -> None:
    source = ROOT / rel
    if source.is_symlink():
        raise ValueError(f"Symlinks are not allowed in template payload: {rel}")
    if not source.is_file():
        raise FileNotFoundError(f"Manifest file missing: {rel}")
    files.add(rel)


def manifest_payload() -> list[Path]:
    manifest = ET.parse(ROOT / "templateDetails.xml").getroot()
    files: set[Path] = set()
    for node in manifest.findall("./files/filename"):
        _add_file(files, _manifest_path(node.text or "", "filename"))
    for node in manifest.findall("./files/folder"):
        rel = _manifest_path(node.text or "", "folder")
        folder = ROOT / rel
        if folder.is_symlink() or not folder.is_dir():
            raise FileNotFoundError(f"Manifest folder missing or unsafe: {rel}")
        for item in folder.rglob("*"):
            if item.is_symlink():
                raise ValueError(f"Symlinks are not allowed in template payload: {item.relative_to(ROOT)}")
            if item.is_file():
                files.add(item.relative_to(ROOT))
    for node in manifest.findall("./media/folder"):
        media_name = _manifest_path(node.text or "", "media folder")
        rel = Path("media") / media_name
        folder = ROOT / rel
        if folder.is_symlink() or not folder.is_dir():
            raise FileNotFoundError(f"Manifest media folder missing or unsafe: {rel}")
        for item in folder.rglob("*"):
            if item.is_symlink():
                raise ValueError(f"Symlinks are not allowed in template payload: {item.relative_to(ROOT)}")
            if item.is_file():
                files.add(item.relative_to(ROOT))
    for node in manifest.findall("./languages/language"):
        rel = Path("language") / _manifest_path(node.text or "", "language")
        _add_file(files, rel)

    # ZIP entry names are case-sensitive in the archive but not on every target OS.
    folded: dict[str, str] = {}
    for rel in files:
        key = rel.as_posix().casefold()
        if key in folded and folded[key] != rel.as_posix():
            raise ValueError(f"Case-insensitive duplicate payload paths: {folded[key]} and {rel}")
        folded[key] = rel.as_posix()
    return sorted(files, key=lambda p: p.as_posix())


def build(output: Path) -> tuple[int, str]:
    payload = manifest_payload()
    output.parent.mkdir(parents=True, exist_ok=True)
    with tempfile.NamedTemporaryFile(dir=output.parent, suffix=".zip", delete=False) as tmp:
        temp_path = Path(tmp.name)
    try:
        with zipfile.ZipFile(temp_path, "w", compression=zipfile.ZIP_DEFLATED, compresslevel=9) as archive:
            for rel in payload:
                source = ROOT / rel
                info = zipfile.ZipInfo(rel.as_posix(), date_time=(2020, 1, 1, 0, 0, 0))
                info.compress_type = zipfile.ZIP_DEFLATED
                info.create_system = 3
                info.external_attr = (stat.S_IFREG | 0o644) << 16
                archive.writestr(info, source.read_bytes(), compress_type=zipfile.ZIP_DEFLATED, compresslevel=9)
        with zipfile.ZipFile(temp_path) as archive:
            names = set(archive.namelist())
            expected = {p.as_posix() for p in payload}
            if names != expected:
                raise RuntimeError(f"ZIP payload mismatch: missing={expected-names}, extra={names-expected}")
            if "templateDetails.xml" not in names:
                raise RuntimeError("ZIP root does not contain templateDetails.xml")
            if any(name.startswith(("tests/", "docs/", "tools/")) for name in names):
                raise RuntimeError("Development-only files leaked into install ZIP")
        temp_path.replace(output)
    except Exception:
        temp_path.unlink(missing_ok=True)
        raise
    digest = hashlib.sha256(output.read_bytes()).hexdigest()
    return len(payload), digest


if __name__ == "__main__":
    parser = argparse.ArgumentParser()
    parser.add_argument("output", nargs="?", default=str(ROOT / "dist" / "tpl_ourspace.zip"))
    args = parser.parse_args()
    count, digest = build(Path(args.output))
    print(f"PASS: built Joomla template ZIP with {count} manifest-controlled files")
    print(f"SHA-256: {digest}")
    print(f"Output: {Path(args.output)}")
