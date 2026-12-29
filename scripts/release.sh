#!/usr/bin/env bash
# Cuts a release locally using the same rules as .github/workflows/release.yml.
set -euo pipefail
cd "$(dirname "$0")/.."

NEXT=$(bash scripts/next-version.sh)

if [ -z "$NEXT" ]; then
  echo "Nothing to release: no feat:/fix:/BREAKING CHANGE commit since the last tag."
  exit 0
fi

if git rev-parse -q --verify "v$NEXT" >/dev/null; then
  echo "Tag v$NEXT already exists, nothing to do."
  exit 0
fi

echo "Releasing v$NEXT"
npx --yes standard-version@9 --release-as "$NEXT"
git push --follow-tags
