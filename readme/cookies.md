# Cookies et mesure d'audience

Module `rapkalin-consent` : bandeau de consentement (tarteaucitron.js, servi
depuis le site) et mesure d'audience, **Matomo** ou **Google Analytics 4**. Même
principe que sur Game France.

- Aucun outil configuré : ni bandeau, ni script, ni cookie.
- Un outil configuré : le bandeau s'affiche, et l'outil ne se charge que chez le
  visiteur qui accepte. Son choix est gardé 6 mois.

## Mise en route, en production

1. Publier la **politique de confidentialité** (l'outil, ce qu'il mesure, la
   durée de conservation) et la choisir dans *Réglages → Confidentialité* : le
   bandeau y renvoie.
2. *Réglages → Cookies* : choisir l'outil, saisir ses identifiants.
3. *Apparence → Menus → Mentions* : retirer le lien « Cookies », remplacé par le
   bouton « Gérer mes cookies » que le thème ajoute en bas de chaque page.
4. La CSP de `website/.htaccess` autorise Google Analytics (choix du 27/12/2026) :
   la reporter dans `shared/.htaccess` sur le serveur. Elle est en observation : sans cette étape la mesure marche, mais
   chaque page signale une violation, et passer la CSP en blocage la couperait.

| Outil | `script-src` | `connect-src` et `img-src` |
| --- | --- | --- |
| Matomo | l'adresse de Matomo | l'adresse de Matomo |
| Google Analytics 4 | `https://*.googletagmanager.com` | `https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com` |

## Ce qui est mesuré

Les pages vues, avec Matomo aussi les clics sur les liens sortants et les
téléchargements. Une demande de contact aboutie se compte par les vues de la
page de confirmation. Aucune donnée publicitaire n'est demandée à Google.

Les visiteurs qui refusent ne sont pas comptés : les chiffres sont des
tendances, pas un total.

## Tester ailleurs qu'en production

`CONSENT_ENABLED='true'` dans le `.env`, puis *Réglages → Cookies*. Étapes de
contrôle dans le navigateur : `README.md` du module.

## Côté thème

- `optelya_consent_button()` (`inc/template.php`), appelée par `footer.php`.
- Couleurs et boutons : `assets/styles/components/_consent.scss`.
