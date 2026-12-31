#!/usr/bin/env bash
# Run every standalone PHP/JavaScript regression test, then the aggregate validator.
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"
for test_file in tests/*.php; do
  case "$test_file" in
    tests/joomla_date_stub.php) continue ;;
  esac
  printf '\n== PHP %s ==\n' "$test_file"
  php "$test_file"
done
for test_file in tests/*.js; do
  printf '\n== Node %s ==\n' "$test_file"
  node "$test_file"
done
printf '\n== Aggregate validator ==\n'
python3 tests/validate.py
printf '\n== Python package builder ==\n'
python3 tests/test_package_builder.py
