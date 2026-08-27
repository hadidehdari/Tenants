#!/usr/bin/env bash
set -euo pipefail
REPO_URL="${REPO_URL:-https://github.com/hadidehdari/Tenants.git}"
BRANCH="${BRANCH:-main}"
if ! git remote get-url origin >/dev/null 2>&1; then git remote add origin "$REPO_URL"; fi
git branch -M "$BRANCH"
echo "Remote: $REPO_URL"
echo "Push requires authenticated GitHub CLI/credential helper/SSH key on this machine."
git push -u origin "$BRANCH"
