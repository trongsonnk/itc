#!/usr/bin/env bash
# Bật toàn bộ extension của dự án sau khi chạy "php flarum install".
set -euo pipefail
cd "$(dirname "$0")/.."

for ext in \
  flarum-lang-vietnamese flarum-messages flarum-gdpr \
  fof-upload fof-polls fof-user-directory fof-best-answer fof-byobu \
  fof-masquerade fof-links fof-pages fof-sitemap fof-terms fof-reactions \
  fof-drafts fof-moderator-notes fof-follow-tags ianm-follow-users fof-oauth
do
  php flarum extension:enable "$ext"
done

php flarum cache:clear
