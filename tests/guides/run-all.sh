#!/usr/bin/env bash
#
# Lance les bancs des gabarits et contenus de guides.
#
#   ./run-all.sh
#
# Prérequis : PHP 8.1+. Aucune connexion réseau, aucune base de données.
# Le rendu réel demande WordPress ; il est vérifié à part.
#
# Codes de sortie : 0 succès · 1 au moins un banc en échec · 2 prérequis absent.

set -uo pipefail
cd "$(dirname "$0")"

PHP_BIN="${PHP_BIN:-php}"
command -v "$PHP_BIN" >/dev/null 2>&1 || {
	echo "PHP introuvable (PHP_BIN=$PHP_BIN)."
	exit 2
}

echecs=0

printf '\n\033[1m── 1/8 — Gabarits, patterns, feuille et contexte\033[0m\n'
"$PHP_BIN" test-guides.php || echecs=$((echecs + 1))

# Le contenant est figé par le banc ci-dessus ; celui-ci fige le CONTENU
# historique versionné dans content/guides/.
printf '\n\033[1m── 2/8 — Contenu historique, maillage et règles éditoriales\033[0m\n'
"$PHP_BIN" test-contenu-guides.php || echecs=$((echecs + 1))

# Le lot 2 a son propre contrat : vingt slugs explicites, structure Gutenberg,
# sources institutionnelles, liens internes et cohérence du publisher dédié.
printf '\n\033[1m── 3/8 — Lot SEO 2 : 20 guides et publisher\033[0m\n'
"$PHP_BIN" test-guides-lot-2.php || echecs=$((echecs + 1))

# Le lot 3 contrôle vingt nouvelles intentions, leur maillage entrant,
# les points réglementaires datés et un publisher qui ne touche pas aux médias.
printf '\n\033[1m── 4/8 — Lot SEO 3 : 20 guides et publisher\033[0m\n'
"$PHP_BIN" test-guides-lot-3.php || echecs=$((echecs + 1))

# Le lot 4 vérifie vingt intentions supplémentaires, les sources officielles
# consultées en 2026, le maillage entrant et leur création comme vraies Pages.
printf '\n\033[1m── 5/8 — Lot SEO 4 : 20 guides et publisher\033[0m\n'
"$PHP_BIN" test-guides-lot-4.php || echecs=$((echecs + 1))

# Le lot 5 poursuit la même arborescence avec vingt intentions inédites,
# leur profondeur, les sources datées et un maillage entrant contrôlé.
printf '\n\033[1m── 6/8 — Lot SEO 5 : 20 guides et publisher\033[0m\n'
"$PHP_BIN" test-guides-lot-5.php || echecs=$((echecs + 1))

# Le lot 6 ajoute vingt guides commerce, projets, eau et règles territoriales,
# avec sources au 1er septembre 2026 et publication dans la même arborescence.
printf '\n\033[1m── 7/8 — Lot SEO 6 : 20 guides et publisher\033[0m\n'
"$PHP_BIN" test-guides-lot-6.php || echecs=$((echecs + 1))

# Le lot 7 ajoute cinquante intentions et rend le rôle commercial d’Urbizen
# explicite grâce à deux appels à l’action vers les formulaires principaux.
printf '\n\033[1m── 8/8 — Lot SEO 7 : 50 guides, publisher et CTA\033[0m\n'
"$PHP_BIN" test-guides-lot-7.php || echecs=$((echecs + 1))

printf '\n'
if [ "$echecs" -eq 0 ]; then
	printf '\033[32mLes huit bancs passent.\033[0m\n'
	exit 0
fi
printf '\033[31m%s banc(s) en échec.\033[0m\n' "$echecs"
exit 1
