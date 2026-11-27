#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"

TAG=legacy-laravel-4.2

if [ ! -d app ]; then
  git -C .. archive "$TAG" > app.tar.tmp || { rm -f app.tar.tmp; exit 1; }
  mkdir app.tmp && tar -x -C app.tmp -f app.tar.tmp
  mv app.tmp app && rm app.tar.tmp
fi