#!/usr/bin/env bash
# Configura git-flow (modelo de Atlassian) para este repositorio.
# Idempotente: se puede ejecutar tantas veces como se quiera.
# Ver docs/gitflow.md
set -euo pipefail

cd "$(git rev-parse --show-toplevel)"

if ! git flow version >/dev/null 2>&1; then
  echo "git-flow no está instalado. En macOS: brew install git-flow-avh" >&2
  exit 1
fi

git fetch origin --prune 2>/dev/null || true

# develop debe existir (local), siguiendo a origin/develop si está publicada.
if ! git show-ref --verify --quiet refs/heads/develop; then
  if git show-ref --verify --quiet refs/remotes/origin/develop; then
    git branch --track develop origin/develop
  else
    git branch develop main
  fi
fi

git config gitflow.branch.master main
git config gitflow.branch.develop develop
git config gitflow.prefix.feature tarea/
git config gitflow.prefix.bugfix bugfix/
git config gitflow.prefix.release release/
git config gitflow.prefix.hotfix hotfix/
git config gitflow.prefix.support support/
git config gitflow.prefix.versiontag ""

echo "git-flow configurado:"
git config --get-regexp '^gitflow\.' | sed 's/^/  /'
