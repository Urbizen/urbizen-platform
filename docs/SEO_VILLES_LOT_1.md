# Pages locales — lot 1

Ce lot publie une Page centrale `/villes/` et vingt Pages enfants dans WordPress. Il ne crée pas d’Articles, de catégories ni de médias.

## Positionnement

Urbizen intervient à distance dans toute la France métropolitaine. Aucune page ne revendique une agence ou un bureau dans la ville ciblée. Chaque contenu apporte des informations propres à la commune : document d’urbanisme en vigueur, contraintes à examiner, procédure de dépôt et liens officiels vérifiés le 1er septembre 2026.

Cette différenciation est volontaire. Des pages quasi identiques créées uniquement pour capter des requêtes géographiques risqueraient d’être assimilées à des pages satellites. Le hub, les sources locales et le maillage vers les guides forment au contraire un répertoire utile et navigable.

## Publication

```sh
wp eval-file scripts/publier-villes-lot-1.php simulation
wp eval-file scripts/publier-villes-lot-1.php
```

Le script est idempotent. Il affecte le gabarit `page-ville`, maintient la hiérarchie `/villes/<slug>/`, pose les métadonnées AIOSEO et vérifie les URL obtenues.

Après déploiement des fichiers du thème, le publieur invalide aussi le cache des motifs WordPress. Sans cette étape, un nouveau motif peut rester temporairement absent du rendu malgré la présence de son fichier sur le serveur.

## Vérification

```sh
bash tests/villes/run-all.sh
```

Le banc statique contrôle les vingt entrées, la substance locale, les sources, les métadonnées, le gabarit et le publieur. Le banc public vérifie les 21 URL, leur H1, canonical, indexabilité, maillage et présence dans le sitemap des Pages.
