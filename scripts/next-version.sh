#!/usr/bin/env bash
# Prints the next semantic version for the commits since the last v* tag.
# Prints nothing when there is no releasable commit.
set -uo pipefail

CURRENT=$(grep -m1 '"version"' package.json | sed -E 's/.*"version"[[:space:]]*:[[:space:]]*"([^"]+)".*/\1/')
LAST_TAG=$(git describe --tags --abbrev=0 --match 'v[0-9]*' 2>/dev/null || true)

if [ -n "$LAST_TAG" ]; then
  RANGE="$LAST_TAG..HEAD"
else
  RANGE="HEAD"
fi

MESSAGES=$(git log --no-merges --pretty=format:'%s %b' "$RANGE")

if printf '%s\n' "$MESSAGES" | grep -qE '^[a-zA-Z]+(\([^)]*\))?!:' \
  || printf '%s\n' "$MESSAGES" | grep -q 'BREAKING CHANGE'; then
  BUMP=major
elif printf '%s\n' "$MESSAGES" | grep -qE '^feat(\([^)]*\))?:'; then
  BUMP=minor
elif printf '%s\n' "$MESSAGES" | grep -qE '^fix(\([^)]*\))?:'; then
  BUMP=patch
else
  exit 0
fi

BASE=${CURRENT%%-*}
IFS=. read -r MAJOR MINOR PATCH <<<"$BASE"

case "$BUMP" in
  major) MAJOR=$((MAJOR + 1)); MINOR=0; PATCH=0 ;;
  minor) MINOR=$((MINOR + 1)); PATCH=0 ;;
  *) PATCH=$((PATCH + 1)) ;;
esac

echo "$MAJOR.$MINOR.$PATCH"
