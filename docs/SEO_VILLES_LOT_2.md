# Pages locales — lot 2

Ce lot ajoute cinquante Pages enfants sous le hub existant `/villes/`. Après publication, le répertoire contient soixante-dix villes. Il ne crée ni Articles, ni catégories, ni médias.

## Ligne éditoriale

Chaque page conserve la méthode des guides Urbizen : identification cadastrale, lecture du document opposable, contrôle des protections et risques, préparation des pièces, puis dépôt auprès du service officiel. Les informations locales et les deux sources officielles ont été vérifiées le 2 septembre 2026.

Urbizen intervient à distance dans toute la France métropolitaine. Les pages ne revendiquent donc aucune agence locale et ne se présentent jamais comme un service municipal. Les cas de transition entre PLU et PLUi sont formulés avec prudence : seul le document devenu opposable au jour du dépôt doit être utilisé.

## Publication

```sh
wp eval-file scripts/publier-villes-lot-2.php simulation
wp eval-file scripts/publier-villes-lot-2.php
```

Le publieur exige que le hub du premier lot existe déjà, vérifie l’absence de collision sur les soixante-dix slugs, met à jour la grille du hub et publie exactement cinquante Pages. Il est idempotent, affecte le gabarit `page-ville`, pose les métadonnées AIOSEO et contrôle chaque URL `/villes/<slug>/`.

## Vérification

```sh
bash tests/villes/run-all.sh
```

Les contrats statiques contrôlent les deux lots, la longueur des contenus locaux, les sources, les métadonnées et la hiérarchie WordPress. Le contrôle public vérifie ensuite les 71 URL, leur H1, leur canonical, leur indexabilité, leur présence dans le hub et dans le sitemap des Pages.
