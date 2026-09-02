#!/usr/bin/env bash
set -uo pipefail
cd "$(dirname "$0")"

PHP_BIN="${PHP_BIN:-php}"
NODE_BIN="${NODE_BIN:-node}"
BASE="${1:-https://urbizen.fr}"
echecs=0

"$PHP_BIN" test-villes-lot-1.php || echecs=$((echecs + 1))
"$PHP_BIN" test-villes-lot-2.php || echecs=$((echecs + 1))
if [ -n "$BASE" ]; then
	"$NODE_BIN" test-villes-70-en-ligne.mjs "$BASE" || echecs=$((echecs + 1))
fi

if [ "$echecs" -gt 0 ]; then
	echo "$echecs banc(s) en échec."
	exit 1
fi

echo "Les bancs du cocon local passent."
