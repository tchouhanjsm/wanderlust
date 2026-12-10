#!/usr/bin/env bash
set -euo pipefail
cd "$(git rev-parse --show-toplevel)"
out="${1:-release}"
mkdir -p "$out"
commit="$(git rev-parse HEAD)"
archive="$out/wanderlust-website-${commit:0:12}.zip"
# Only tracked application, public, view, operator-tool and documentation files.
git archive --format=zip --output="$archive" "$commit" app public views bin docs README.md
unzip -tq "$archive"
# Refuse known data/secret file types, even if mistakenly committed under an allowed directory.
if unzip -Z1 "$archive" | grep -Ei '(^|/)(\.git(/|$)|\.env($|\.)|storage(/|$)|node_modules(/|$))|\.(sqlite3?|db|pem|key)(-(wal|shm|journal))?$'; then
 rm -f "$archive"
 echo "Unsafe release file detected. Package removed." >&2
 exit 1
fi
printf '%s\n' "$commit" > "$out/COMMIT.txt"
(cd "$out" && sha256sum "$(basename "$archive")" > SHA256SUMS)
printf '%s\n' "$archive"
