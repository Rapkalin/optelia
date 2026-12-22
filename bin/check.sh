#!/usr/bin/env bash
# =============================================================================
# Vérification globale, à lancer avant chaque commit : tout ce que la CI
# contrôle sur le code, plus les alertes que CodeQL remonterait après coup
# (code inutilisé, expressions douteuses). Les contrôles tournent en parallèle ;
# le détail n'est affiché que pour ceux qui échouent.
#
#   bin/check.sh
# =============================================================================
set -uo pipefail
cd "$(dirname "$0")/.."

LOGS=$(mktemp -d)
trap 'rm -rf "$LOGS"' EXIT
NAMES=()
PIDS=()

start() {
    local name=$1
    shift
    "$@" > "$LOGS/$name" 2>&1 < /dev/null &
    NAMES+=("$name")
    PIDS+=($!)
}

php() { docker compose exec -T php "$@"; }
# Sans nom de conteneur imposé : deux contrôles Node tournent en même temps.
node() { docker compose run --rm -T --name "optelya-check-$1-$$" node sh -c "$2"; }

start php-style php composer lint
start php-code php composer types
start php-stan php composer stan
start php-tests php composer test -- --compact
start php-lock php composer validate --no-check-publish
start php-cve php composer audit --locked --abandoned=ignore
start js-scss node lint "npm run lint"
start build-cve node build "npm run build && npm audit"
start git-espaces git diff HEAD --check

FAILED=0
for i in "${!PIDS[@]}"; do
    if wait "${PIDS[$i]}"; then
        echo "✔ ${NAMES[$i]}"
    else
        echo "✖ ${NAMES[$i]}"
        tail -n 60 "$LOGS/${NAMES[$i]}"
        FAILED=1
    fi
done
exit "$FAILED"
