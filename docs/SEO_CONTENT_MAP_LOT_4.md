# Carte de contenu SEO — lot 4 de 20 guides

**28 août 2026.** Branche `feat/guides-seo-lot-4`, à publier dans la même arborescence WordPress que les lots précédents : Pages enfants de `Guides`, gabarit `page-guide`, URL `/guides/<slug>/`.

## Règles éditoriales

1. Une intention principale, un slug, un title, une description et une requête cible uniques par page.
2. Les seuils et procédures sont vérifiés sur Service-Public, Légifrance, le Géoportail de l’urbanisme ou un formulaire officiel en vigueur au 28 août 2026.
3. Chaque guide sépare la formalité nationale, la conformité au document local, les secteurs protégés et les règles extérieures à l’urbanisme.
4. Une dispense de formalité n’est jamais présentée comme une autorisation de construire partout.
5. Chaque nouvelle page renvoie vers au moins deux guides complémentaires et reçoit au moins deux liens entrants.
6. Aucun tarif inventé, aucune promesse d’accord et aucun visuel décoratif générique.

## Les 20 guides

| # | Slug | Requête principale | Intention et frontière | Catégorie | Source principale |
|---|---|---|---|---|---|
| 1 | `piscine-hors-sol-declaration-prealable-permis` | piscine hors sol autorisation | Décider selon durée, surface, couverture et secteur ; distinct de la piscine enterrée | `autorisations-projets` | Service-Public F31404 |
| 2 | `abri-piscine-couverture-haute-autorisation` | abri piscine autorisation | Distinguer abri ajouté et création simultanée avec le bassin | `autorisations-projets` | Service-Public F35108 |
| 3 | `jacuzzi-spa-jardin-autorisation-urbanisme` | jacuzzi jardin autorisation | Qualifier spa temporaire, permanent, encastré ou couvert | `autorisations-projets` | Service-Public F31475 |
| 4 | `container-terrain-prive-autorisation-urbanisme` | container terrain privé autorisation | Traiter le module comme une construction selon usage, durée et dimensions | `autorisations-projets` | Service-Public F31471 |
| 5 | `poulailler-abri-animaux-declaration-prealable` | poulailler déclaration préalable | Expliquer la formalité sans confondre urbanisme, santé et voisinage | `autorisations-projets` | Service-Public F31471 |
| 6 | `appentis-auvent-preau-autorisation-urbanisme` | appentis autorisation urbanisme | Qualifier une couverture ouverte et calculer son emprise | `autorisations-projets` | Service-Public F31473 |
| 7 | `affouillement-exhaussement-sol-declaration-prealable` | affouillement exhaussement déclaration | Appliquer les seuils cumulatifs aux mouvements de terre autonomes | `autorisations-projets` | Code de l’urbanisme R.421-23 |
| 8 | `cave-sous-sol-autorisation-urbanisme` | cave sous-sol autorisation | Calculer la surface et intégrer terrassement, façades et risques | `autorisations-projets` | Service-Public F24612 |
| 9 | `mezzanine-surface-plancher-autorisation` | mezzanine autorisation urbanisme | Calculer hauteur, trémie et surface créée sans emprise nouvelle | `autorisations-projets` | Service-Public F37923 |
| 10 | `division-batiment-plusieurs-logements-autorisation` | division maison plusieurs logements autorisation | Vérifier travaux, destination, stationnement, réseaux et permis de diviser | `conseils-demarches` | Service-Public F37976 |
| 11 | `construire-zone-naturelle-plu` | construire zone naturelle | Lire les exceptions strictes de la zone N sans promettre de constructibilité | `regles-urbanisme` | Code de l’urbanisme R.151-24 et L.151-11 |
| 12 | `rnu-commune-sans-plu-terrain-constructible` | commune sans PLU terrain constructible | Expliquer la partie urbanisée et les exceptions sans inventer de limite graphique | `regles-urbanisme` | Code de l’urbanisme L.111-3 à L.111-10 |
| 13 | `carte-communale-terrain-constructible` | carte communale terrain constructible | Lire le plan puis appliquer RNU, risques et servitudes | `regles-urbanisme` | Code de l’urbanisme L.161-4 |
| 14 | `terrain-viabilise-constructible-difference` | terrain viabilisé constructible différence | Distinguer réseaux disponibles et droit de réaliser un projet précis | `conseils-demarches` | Service-Public F1633 |
| 15 | `terrain-enclave-acces-permis-construire` | terrain enclavé permis construire | Séparer droit civil de passage et accès suffisant pour le permis | `conseils-demarches` | Code civil 682 à 685-1 et R.111-5 |
| 16 | `assainissement-non-collectif-permis-construire-spanc` | assainissement non collectif permis construire | Coordonner étude, avis SPANC, attestation et plan de masse | `conseils-demarches` | Service-Public F447 |
| 17 | `servitude-utilite-publique-terrain-construction` | servitude utilité publique terrain | Retrouver acte et plan de la SUP puis adapter le projet | `regles-urbanisme` | Code de l’urbanisme L.151-43 |
| 18 | `hauteur-construction-calcul-regle-plu` | hauteur construction PLU | Appliquer la définition locale au terrain naturel, égout, faîtage ou acrotère | `regles-urbanisme` | Code de l’urbanisme R.151-39 |
| 19 | `stationnement-plu-projet-construction` | stationnement PLU construction | Calculer les obligations par destination et représenter leur faisabilité | `regles-urbanisme` | Code de l’urbanisme L.151-30 à L.151-37 |
| 20 | `sursis-a-statuer-autorisation-urbanisme` | sursis à statuer urbanisme | Suivre motif, deux ans maximum et confirmation de la demande | `conseils-demarches` | Service-Public F1986 |

## Maillage

- **Bassins** : piscine hors sol ↔ abri de piscine ↔ jacuzzi et spa.
- **Annexes** : container ↔ poulailler ↔ appentis ↔ hauteur ↔ terrassement.
- **Surfaces et logements** : cave ↔ mezzanine ↔ division ↔ stationnement ↔ assainissement.
- **Constructibilité du terrain** : zone N ↔ RNU ↔ carte communale ↔ viabilisation ↔ accès ↔ servitudes ↔ sursis.
- Les guides historiques sur le PLU, les surfaces, les secteurs protégés, les changements de destination, la zone agricole et les refus complètent ces grappes.

## Garde de publication

- simulation WordPress confirmant exactement 20 créations et aucun conflit de slug ;
- sauvegarde datée de la base, du thème et de l’inventaire avant écriture ;
- publication comme Pages sous `Guides`, avec `page-guide`, catégorie et métadonnées AIOSEO ;
- contrôle des 20 URL, H1, canonical, indexabilité, sitemap des Pages et absence du sitemap des Articles ;
- validation de la grille `/guides/` sur ordinateur et mobile ;
- tests globaux verts avant et après publication.
