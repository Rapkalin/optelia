# Sécurité

Quatre couches : la **configuration**, le **serveur web**, le **thème** et la
**CI**. Chaque mesure ci-dessous a été vérifiée sur l'environnement local.

## 1. Configuration — `config/application.php`

| Constante | Valeur | Rôle |
| --- | --- | --- |
| `DISALLOW_FILE_EDIT` | `true` | Pas d'éditeur de code dans l'admin. |
| `DISALLOW_FILE_MODS` | `true` (sauf `development`) | Pas d'installation de plugin ou de thème depuis l'admin. |
| `AUTOMATIC_UPDATER_DISABLED` | `true` | Les mises à jour passent par Composer. |
| `WP_DEBUG_DISPLAY` | `false` en production | Aucune erreur renvoyée au navigateur. |
| `DISALLOW_INDEXING` | `true` en `development` et `staging` | La préprod n'est pas indexée (`noindex, nofollow`). |

> `DISALLOW_FILE_MODS` ne bloque **pas** WP-CLI : `wp language core install`
> fonctionne malgré lui (vérifié en `staging`).

Les **sels** viennent du `.env`, uniques par environnement, jamais versionnés.

## 2. Serveur web — `website/.htaccess`

Tout est dans le bloc `# BEGIN Optelya Security`, **au-dessus** du bloc généré
par WordPress (réécrit par `wp rewrite flush --hard`).

En préprod et en production, **c'est `shared/.htaccess` qui est servi** (le
fichier du dépôt y arrive en `.htaccess.dist`, référence non servie) : une
modification de ce bloc doit être reportée à la main sur chaque serveur — voir
[`deploiement.md`](deploiement.md).

### En-têtes posés

| En-tête | Valeur |
| --- | --- |
| `Content-Security-Policy-Report-Only` | voir ci-dessous — **front uniquement** |
| `X-Content-Type-Options` | `nosniff` |
| `Referrer-Policy` | `strict-origin-when-cross-origin` |
| `Permissions-Policy` | `geolocation=(), camera=(), microphone=(), payment=(), browsing-topics=()` |
| `X-Frame-Options` | `SAMEORIGIN` |
| `Cross-Origin-Opener-Policy` | `same-origin` |
| `Strict-Transport-Security` | `max-age=31536000` (un an), depuis la 1.0.0. **Sans `includeSubDomains`** : un futur sous-domaine sans certificat deviendrait inaccessible. Ignoré sur http (site local) |
| `X-Robots-Tag` | `noindex`, sur `/app/uploads/optelya/` seulement (copies des pages 500 et maintenance), depuis la 3.6.1 |

> `X-Frame-Options: SAMEORIGIN` empêche d'afficher le site dans une iframe
> d'une autre origine — y compris un outil de recette local. C'est voulu.

### Fichiers refusés (403)

Fichiers cachés (dont `.env`), `wp-config.php`, `composer.json`/`.lock`,
`package*.json`, `.log`, `.ini`, `.sh`, `.sql`, `.bak`, `xmlrpc.php`, et les
dossiers `vendor/` / `node_modules/` sous `app/`.

Depuis la 3.6.1 (audit du 14/12/2026), aussi :

| Chemin | Pourquoi |
| --- | --- |
| `vendor/` à la racine web | `vendor/composer/installed.json` listait toutes les dépendances et leurs versions |
| `readme` et `changelog` des plugins et mu-plugins | Ils donnent la version installée |
| `app/themes/*/acf-json/` | Structure complète des champs |
| `readme.html`, `license.txt`, `wp-admin/install.php` du cœur | Signature WordPress, sans usage public |
| Drop-ins (`php-error.php`, `db-error.php`, `maintenance.php`), `advanced-cache.php`, `wp-cache-config.php` | Chargés par WordPress, jamais appelés en HTTP (ils répondaient 200 vide ou 500) |
| Tout `.php`, `.phtml`, `.phar` sous `app/uploads/` | Défense de dernier rang : le thème y écrit les pages 500 et maintenance |

Le listage des dossiers est coupé par `IndexIgnore *` : `Options -Indexes` exigerait `AllowOverride
Options`, que beaucoup de mutualisés refusent avec une erreur 500.

### Audit du 25/12/2026 (5.7.0)

- **Routes REST** : le routeur de WordPress ignore la casse. Tout contrôle fondé
  sur le chemin doit la neutraliser (`/wp/v2/Users` contournait le nôtre).
- **`wp-signup.php` et `wp-activate.php`** redirigeaient vers l'adresse de connexion
  personnalisée : 404 depuis `rapkalin-security` 1.2.1.
- **Actions GitHub tierces épinglées par empreinte** (celles qui voient la clé SSH
  ou les jetons) : pour en monter une, remplacer l'empreinte **et** le commentaire
  de version.

### CSP

```
default-src 'self'; script-src 'self' https://*.googletagmanager.com;
style-src 'self' 'unsafe-inline'; img-src 'self' data: <Google>;
font-src 'self'; connect-src 'self' <Google>;
frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'
```

- **En observation** (`-Report-Only`) : rien n'est bloqué, les violations
  s'affichent dans la console. Pour l'appliquer, parcourir chaque gabarit
  console ouverte, corriger, puis retirer `-Report-Only`.
- **Retirée sous `/wordpress-core/`** (admin et connexion, qui reposent sur du
  script inline) par une condition `expr=` de `Header`. La page de connexion
  porte quand même un `Content-Security-Policy: frame-ancestors 'self'` : il
  est posé par WordPress lui-même, pas par ce bloc.
- **`<Google>`** = `https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com` :
  Google Analytics, chargé après accord — voir [`cookies.md`](cookies.md).
- **`font-src 'self'`** tient parce que les polices sont **hébergées sur le
  site** (`@fontsource`, compilées dans `dist/fonts/`). Aucune requête vers
  Google Fonts.

## 3. Thème — `inc/security.php`

| Mesure | Pourquoi |
| --- | --- |
| Emoji du cœur désactivé | Supprime un `<script>` inline : c'est ce qui permet `script-src 'self'`. |
| Préchargement spéculatif désactivé | Même raison : WordPress l'écrit en `<script type="speculationrules">` inline. Une page à ancres n'en tire rien. |
| `<meta name="generator">` supprimé | Ne plus annoncer la version de WordPress. Le `?ver=` des assets du cœur (admin, connexion) est **gardé** : sans lui, une mise à jour laisserait un mois d'anciens styles en cache. |
| Liens RSD / WLW supprimés | Endpoints legacy qui annoncent XML-RPC. |
| XML-RPC désactivé | Bruteforce et amplification pingback. |
| `?author=N` et `/author/<login>/` en **404** | Bloque l'énumération des comptes. |
| `/wp/v2/users` fermé aux anonymes (401) | Équivalent JSON de la fuite précédente. |
| Auteur retiré des aperçus de page (`/wp-json/oembed/…`) | Ils donnaient `author_name` et l'adresse `/author/<login>/` : troisième fuite de l'identifiant (3.6.1). |
| Message de connexion générique | Ne confirme plus quels comptes existent. |

> **Énumération des comptes : la priorité compte.** Accroché à la priorité par
> défaut (10), le blocage passait **après** `redirect_canonical()` du cœur, qui
> envoyait `?author=1` vers `/author/admin/` — l'identifiant fuitait. Il tourne
> donc en priorité 1, et répond 404 **que le compte existe ou non** : une
> redirection pour les comptes connus et une 404 pour les autres les
> distingueraient encore. Vérifié : les réponses sont identiques octet pour
> octet. **LCDS a le même défaut** (constaté le 23/10/2026).

## 4. ACF

- Les écrans d'ACF ne s'affichent qu'en `development` et `local` : ailleurs, ils seraient la porte par laquelle la configuration
  divergerait du dépôt (`acf-json/`). La saisie des contenus n'est pas touchée.
- Tout appel à ACF est gardé : sans le plugin, la page répond 200, sans ses
  sections (`tests/Unit/AcfGuardTest.php`).
- Les valeurs saisies sont échappées en sortie (`esc_html`, `esc_url`,
  `esc_attr`) ; un lien ouvert dans un nouvel onglet porte `rel="noopener"`.

## 5. E-mails

Le transport passe par **`wp_mail()` + le hook `phpmailer_init`**, jamais par une
instance PHPMailer tirée de Composer : WordPress embarque sa propre copie de la
classe et la charge par un `require_once` nu — deux copies dans la même requête
finissent en erreur fatale. Réglages → Email est réservé à `manage_options`, et
le mot de passe SMTP est chiffré en base — voir [`email.md`](email.md).

## 6. Journal

*Comptes → Connexions*, *Outils → Activité* et *Outils → Journal*
(`manage_options`) gardent 90 jours de connexions (réussies et échouées), de
modifications (contenus, comptes, réglages) et d'erreurs PHP et d'e-mails en
échec. **Aucune adresse IP**, chaînes de requête retirées des
chemins, destinataires d'e-mails omis. Outil de diagnostic, pas piste d'audit :
deux requêtes simultanées peuvent perdre une entrée — voir
[`journal.md`](journal.md).

## 7. Connexion — module `rapkalin-security` (1.2.0)

| Mesure | Détail |
| --- | --- |
| **Tentatives limitées** | Blocage de 15 minutes après **5 échecs depuis une même adresse IP**, ou **10 sur un même identifiant** (plus haut : n'importe qui connaissant l'identifiant pourrait sinon bloquer son titulaire). Pendant le blocage, même le bon mot de passe est refusé, avec le message « Trop de tentatives échouées. Réessayez dans 15 minutes. ». Le blocage est inscrit dans *Comptes → Connexions*. Adresse IP et identifiant hachés, oubliés après 15 minutes |
| **Raccourcis coupés** | `/login`, `/admin`, `/dashboard`, `/wp-login.php`, `/wp-admin` répondent **404** au lieu de mener à la connexion |
| **Adresse de connexion personnalisée** | `LOGIN_SLUG` dans le `.env` ([`variables-env.md`](variables-env.md)). L'adresse réelle et l'admin pour un visiteur déconnecté répondent 404 ; formulaire, déconnexion, mot de passe oublié (lien de l'e-mail compris), pages protégées et reconnexion passent par l'adresse personnalisée. `admin-ajax.php` et `admin-post.php` restent accessibles |

> **C'est de la dissimulation, pas un verrou** : elle réduit le bruit des
> robots ; la protection réelle contre les mots de passe devinés est la
> limitation des tentatives (et des mots de passe forts). **Perdre l'adresse**
> : elle est dans `shared/.env` ; `wp option`/WP-CLI ne dépendent pas d'elle.
> Derrière un proxy ou un CDN, tous les visiteurs partagent son adresse IP : la
> limite par IP serait alors à revoir.

## 8. Formulaire de contact

Aucun service tiers, aucun cookie. Champ piège, délai minimal signé, 5 envois
par heure et par visiteur, validation serveur, en-têtes d'e-mail non
injectables. Destinataire du contact dans *Contact → Configuration* (éditeur et
administrateur) ; destinataire des inscriptions saisi sur chaque événement,
modifiable par qui modifie l'événement (risque accepté le 14/12/2026 ; chaque
changement est signalé par e-mail au destinataire du contact). Une demande de contact
n'est gardée que trois mois et sans son message (nom, e-mail, page) ; les
inscriptions trois mois après l'événement ; les deux dans *Contact → Données
personnelles* — voir [`contact.md`](contact.md).

## 9. CI

- **CVE des dépendances** : `composer audit --locked`.
- **Secrets** : gitleaks sur les commits poussés ou ceux de la pull request
  (pas sur tout l'historique : vérifié dans le code de `gitleaks-action`).
- **SAST** : CodeQL, JavaScript uniquement (CodeQL ne supporte pas PHP).

Voir [`ci-cd.md`](ci-cd.md).
