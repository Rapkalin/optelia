# Déploiement

Deux environnements, sur le **même serveur que LCDS**, déployés par GitHub
Actions.

| Environnement | Déclencheur | Chemin distant |
| --- | --- | --- |
| Préprod | poussée sur `develop` (ou lancement manuel) | `$HOME/preprod-optelya` |
| Production | poussée d'un **tag** égal à la version de `composer.json`, sur `main` (une poussée sur `main` ne déploie rien) | `$HOME/prod-optelya` |

> ⚠️ Tant que le site n'est pas lancé, garder
> `WP_ENV='staging'` dans `shared/.env` : les moteurs de recherche n'indexent
> pas le site (`noindex`). En `production`, ils le pourraient dès que le domaine
> répond.

> `remote_path` est **relatif au home SSH** (`preprod-optelya`, pas
> `~/preprod-optelya`) : un `~` passé par une variable n'est pas développé par
> le shell.

## Arborescence sur le serveur

```text
~/prod-optelya/
├── shared/              # JAMAIS écrasé : uniquement de l'état persistant
│   ├── .env             # configuration et secrets de l'environnement
│   ├── plugins/         # plugins sous licence (ACF Pro), déposés à la main
│   ├── .htaccess        # celui qu'Apache sert (amorcé au 1er déploiement)
│   ├── .htpasswd        # optionnel : mot de passe (préprod)
│   ├── uploads/         # médias
│   └── cache/
├── config/              # release
├── website/             # release — DocumentRoot du vhost
├── composer.json        # release — le pied de page y lit la version
├── wp-cli.yml           # release
└── old_release/         # copie de la release précédente (rollback)
```

Le `DocumentRoot` pointe sur `~/prod-optelya/website`, avec `AllowOverride All`
— sans quoi les en-têtes de sécurité ne sont pas posés.

| Chemin dans la release | Pointe vers |
| --- | --- |
| `website/.env` | `shared/.env` |
| `website/.htaccess` | `shared/.htaccess` |
| `website/.htpasswd` | `shared/.htpasswd` *(si présent)* |
| `website/app/uploads` | `shared/uploads` |
| `website/app/cache` | `shared/cache` |
| `website/app/plugins/<plugin>` | `shared/plugins/<plugin>` |

## Ce que fait le workflow

**Contrôle du tag** (production) : le job `release-tag` refuse un tag différent
de la `version` de `composer.json`, ou posé sur un commit absent de `main`. Le
déploiement attend ce contrôle, la CI et CodeQL.

**Build** : `composer install --no-dev`, `npm ci && npm run build` dans le thème
(`dist/` n'est pas versionné), suppression de `node_modules`, archive de
`website/`, `config/`, `wp-cli.yml` et `composer.json`. Le `.htaccess` du dépôt
y est renommé `.htaccess.dist` (voir plus bas).

> **Pourquoi deux jobs (build, déploiement) et un artefact** : `npm ci` et
> `composer install` exécutent du code tiers. Le job de build n'a pas les
> secrets de l'environnement ; seul le job de déploiement reçoit la clé SSH. Les
> fusionner ferait tourner ce code tiers sur la machine qui détient la clé de
> production (décision du 05/11/2026). L'artefact est gardé **1 jour** : pour
> relancer un déploiement plus tard, relancer tout le workflow.

**Envoi** :

1. copie de la release en place vers `old_release/` ;
2. `rsync --delete`, qui exclut `/shared`, `/old_release`, les chemins liés à
   `shared/` et `website/app/debug.log` (journal de la préprod) — **chaque
   motif commence par `/`**, sinon rsync exclut tout
   dossier de ce nom à n'importe quelle profondeur (incident LCDS : un dossier
   `shared/` du cœur WordPress supprimé) ;
3. recréation des liens vers `shared/` ;
4. si WP-CLI tourne avec un PHP ≥ 8.5 : mise à jour de la base au niveau du
   cœur livré (`wp core update-db`, sans effet si elle est à jour ; **en
   échec, le déploiement finit en rouge** après avoir joué les étapes
   suivantes), activation des plugins de `shared/plugins/`, contenu initial (`optelya_seed()`, joué une seule fois
   par environnement), `wp cache flush`, `wp rewrite flush` et
   `wp rapkalin-cache flush`. WP-CLI est cherché d'abord en `/usr/bin/wp`
   (le phar, celui qui marche à la main : `php8.5 /usr/bin/wp …`), puis par
   `command -v wp`. **Sans WP-CLI, le déploiement finit en rouge** : le code est
   en ligne mais pas son contenu, et l'erreur donne les deux commandes à lancer
   à la main. Jusqu'à la 2.2.0, ce n'était qu'un avertissement, passé inaperçu :
   l'amorçage des 2.0.0 à 2.2.0 a été joué à la main le 21/11/2026.

> **ACF Pro est exclu de rsync, nommément** (`--exclude=/website/app/plugins/advanced-custom-fields-pro`) :
> sans ça, `--delete` emporte son lien et l'accueil perd ses sections jusqu'à
> l'étape 3 (vérifié en simulation : le lien survit au second déploiement). Un
> nouveau plugin payant demande sa propre exclusion.

## Modules maison (mu-plugins)

`rapkalin-mail` (*Réglages → Email*, voir [`email.md`](email.md)),
`rapkalin-security` (*Comptes → Connexions*, *Outils → Activité* et *Outils →
Journal*, voir [`journal.md`](journal.md)), `rapkalin-consent` (*Réglages →
Cookies*, voir [`cookies.md`](cookies.md)) et `rapkalin-cache` (purge des
caches, voir [`cache.md`](cache.md)) sont des **paquets Composer**, chacun dans
son dépôt GitHub **privé** (décision du 06/11/2026) :

| Paquet | Dépôt |
| --- | --- |
| `rapkalin/rapkalin-cache` | <https://github.com/Rapkalin/rapkalin-cache> |
| `rapkalin/rapkalin-consent` | <https://github.com/Rapkalin/rapkalin-consent> |
| `rapkalin/rapkalin-mail` | <https://github.com/Rapkalin/rapkalin-mail> |
| `rapkalin/rapkalin-security` | <https://github.com/Rapkalin/rapkalin-security> |

Composer les installe dans `website/app/mu-plugins/<module>/` et ils partent
avec la release, comme le reste. Un mu-plugin n'a pas besoin d'être activé.

- **Mettre à jour un module** : publier une version dans son dépôt (en-tête
  `Version:`, `CHANGELOG.md`, tag `X.Y.Z`, sans « v »), puis ici
  `composer update rapkalin/<module>`, committer `composer.lock` et déployer.
  Plus rien à copier sur le serveur.
- **Accès aux dépôts privés** : un jeton GitHub *fine-grained*, en **lecture
  seule** (*Contents : Read-only*), limité aux quatre dépôts, avec une date
  d'expiration.
  - **en CI** : secret de **dépôt** `COMPOSER_AUTH`, au format
    `{"github-oauth":{"github.com":"<jeton>"}}`. C'est le seul secret que reçoit
    le job de build, qui exécute du code tiers ; la clé SSH de déploiement
    reste réservée au job de déploiement. Une pull request venue d'un fork ne
    le reçoit pas et échoue à l'installation ;
  - **en local** : `auth.json` à la racine du dépôt (ignoré par Git), même
    contenu.
  - **À son expiration**, `composer install` échoue en CI : le renouveler aux
    deux endroits.
- **Contrôles** : chaque module a sa CI (Pint, PHPCS, PHPStan, Pest) dans son
  dépôt. Ce projet ne les analyse pas et n'exécute pas leurs tests.
- **Dépôt public** : `composer.json` et `composer.lock` y montrent le nom des
  dépôts privés et leurs empreintes de commit. Ce ne sont pas des secrets, le
  code reste privé. Les dépôts `vcs` passent avant Packagist : un paquet du même
  nom publié sur Packagist ne serait pas pris.

> **Passage aux paquets (0.22.0)** : jusqu'ici, les modules étaient déposés à
> la main dans `shared/mu-plugins/` et reliés par le déploiement. Au premier
> déploiement de la 0.22.0, rsync remplace ces liens par les dossiers installés
> par Composer. `shared/mu-plugins/` ne sert plus : le supprimer **après** avoir
> vérifié que le site tourne.

> **Sur ce serveur, `wp` est une enveloppe shell** qui lance WP-CLI avec
> **PHP 8.0 par défaut** — trop vieux : l'autoloader exige 8.5 et refuse de
> démarrer. Elle se règle par la variable `uiwpcli_PHP_FLAVOR` (constaté au
> premier déploiement, 25/10/2026 ; PHP 8.5 disponible en `/usr/bin/php8.5-cli`).
> En SSH, **toujours** commencer par :
>
> ```bash
> export uiwpcli_PHP_FLAVOR=php8.5
> ```
>
> Le workflow fait de même, et choisit sa méthode sur la **sortie** de
> `wp --info` (PHP ≥ 8.5 exigé), jamais sur le code de retour : `php8.5 <script
> shell>` recopie le script et sort en 0 — c'est ainsi que, jusqu'à la 0.3.1,
> aucune commande wp n'a tourné au déploiement, sans alerte. LCDS, même serveur
> et même code, est concerné.

## `.htaccess` : le dépôt est la référence, `shared/` est servi

Chaque environnement peut ajouter ses directives (mot de passe en préprod).

- Le fichier du dépôt arrive en **`website/.htaccess.dist`** : rsync ne touche
  jamais au lien `website/.htaccess -> shared/.htaccess`. Sinon, entre l'envoi
  et la recréation du lien, Apache appliquerait le fichier du dépôt, **sans le
  mot de passe de la préprod**. Le `.htaccess.dist` n'est pas servi (403,
  vérifié).
- Au premier déploiement, `shared/.htaccess` est copié depuis
  `.htaccess.dist`. Ensuite, une divergence est **signalée** dans le résumé du
  run : reporter alors le changement à la main sur chaque serveur.

### Protéger la préprod par mot de passe

```bash
htpasswd -c ~/preprod-optelya/shared/.htpasswd nom-utilisateur
```

Puis en tête de `~/preprod-optelya/shared/.htaccess` (chemin **absolu**) :

```apache
AuthType Basic
AuthName "Acces restreint"
AuthUserFile /home/USER/preprod-optelya/shared/.htpasswd
Require valid-user
```

## Secrets GitHub

*Settings > Secrets and variables > Actions.* Ce sont **les mêmes valeurs que
LCDS** (même serveur).

| Secret | Obligatoire | Contenu |
| --- | --- | --- |
| `DEPLOY_HOST` | oui | Hôte SSH |
| `DEPLOY_USER` | oui | Utilisateur SSH |
| `DEPLOY_KEY` | oui | Clé **privée** complète, en-têtes compris |
| `DEPLOY_KEY_PASS` | non | Passphrase de la clé |
| `DEPLOY_FINGERPRINT` | non | Empreinte SHA256 de l'hôte (`ssh-keyscan <host> \| ssh-keygen -lf -`) |
| `YOJIMO_TOKEN` | non | Veille des dépendances (Yojimo), jeton généré sur la fiche du site — **secret d'environnement**, un par environnement |
| `YOJIMO_URL` | non | Racine de Yojimo, sans `/api/inventory` — **variable** de dépôt de préférence, secret accepté |

## Première mise en service d'un environnement

Avant le premier déploiement :

1. créer la base MySQL chez l'hébergeur ;
2. pointer le domaine sur `<remote_path>/website` ;
3. créer le dossier et le `.env` :

   ```bash
   mkdir -p ~/preprod-optelya/shared/{plugins,uploads,cache}
   ```

4. déposer ACF Pro dans `shared/plugins/` :

   ```bash
   scp -r advanced-custom-fields-pro user@serveur:~/preprod-optelya/shared/plugins/
   ```

   (les modules maison viennent de Composer : rien à déposer) ;

   > ⚠️ **Licence** : chaque site en production doit être couvert par une
   > licence ACF Pro. Vérifier que celle de l'agence couvre Optelya avant la
   > mise en ligne.

   puis `~/preprod-optelya/shared/.env` à partir de
   [`.env.example`](../.env.example) — ⚠️ **remplacer les huit `generateme`** :
   `bin/init.sh` les génère en local, mais il ne tourne pas sur le serveur ;
   laissés tels quels, ce sont des clés publiques qui permettent de forger des
   cookies de connexion. Puis `WP_ENV='staging'` (ou
   `'production'`), le vrai `WP_HOME` **sans slash final**, les accès base et
   des **sels uniques** (<https://roots.io/salts.html>). **`SMTP_HOST` vide** :
   l'envoi des e-mails se règle alors dans *Réglages → Email* — voir
   [`email.md`](email.md). **`PAGE_CACHE='true'`** : sans lui, le cache de page
   reste éteint — voir [`cache.md`](cache.md).

Après le premier déploiement, installer WordPress et le passer en français :

```bash
export uiwpcli_PHP_FLAVOR=php8.5
cd ~/prod-optelya          # ou ~/preprod-optelya
wp core install --url="https://…" --title="Optelya" \
  --admin_user="…" --admin_email="…" --prompt=admin_password
wp site switch-language fr_FR
```

Le thème `optelya` est activé par l'installation (`WP_DEFAULT_THEME`). Les
fichiers de langue du cœur sont versionnés : ils partent avec la release.
Relancer ensuite le workflow de déploiement (*Actions → Déploiement preprod →
Run workflow*) : il active ACF Pro et pose le contenu initial. À la main :

```bash
wp plugin activate advanced-custom-fields-pro
wp eval 'foreach (optelya_seed() as $line) { echo $line, PHP_EOL; }'
```

### Activer la licence ACF Pro

**Pas depuis l'admin** : hors `development`, le thème masque les écrans d'ACF
(voir [`securite.md`](securite.md)), et ACF fait disparaître avec eux sa page
de licence. La constante `ACF_PRO_LICENSE` ne s'active pas non plus : ACF la
garde derrière le même réglage (`pro/updates.php`, vérifié en 6.8.7). Les deux
gardes valent aussi pour LCDS.

`acf_pro_activate_license()` n'a pas cette garde : l'activation passe par
WP-CLI, la clé lue sans écho pour ne pas finir dans l'historique du shell.

```bash
export uiwpcli_PHP_FLAVOR=php8.5
cd ~/prod-optelya          # ou ~/preprod-optelya
read -rs ACF_KEY && export ACF_KEY
wp eval 'print_r(acf_pro_activate_license(getenv("ACF_KEY"), true));'
unset ACF_KEY
```

> Non éprouvé avec une vraie clé : la fonction et l'absence de garde sont
> vérifiées dans le code d'ACF, pas l'appel au serveur de licences.

## Pages 500 et maintenance (3.6.0)

Quand WordPress ne peut plus répondre, il ne peut pas non plus afficher une
page du thème. Le thème en écrit donc une **copie fixe**, tant qu'il tourne :
`shared/uploads/optelya/500.html` et `maintenance.html`, refaites à chaque
enregistrement de *Réglages → Configuration* et à chaque nouvelle version
(`inc/system-pages.php`). Elles survivent aux déploiements.

| Panne | Qui sert la page | Code |
| --- | --- | --- |
| Erreur fatale PHP | drop-in `website/app/php-error.php` | 500 |
| Base de données injoignable | drop-in `website/app/db-error.php` | 500 |
| Maintenance (fichier `.maintenance` du cœur) | drop-in `website/app/maintenance.php` | 503, `Retry-After: 600` |
| PHP ne répond plus du tout | Apache, `ErrorDocument` du `.htaccess` | 500 ou 503 |

Sans copie (jamais écrite, uploads perdus), les drop-ins affichent une page de
secours minimale. Les `ErrorDocument` sont à **reporter à la main** dans
`shared/.htaccess` (voir plus haut).

**Mettre le site en maintenance** pour une intervention : écrire l'heure de
retour dans le texte de maintenance, enregistrer, puis en SSH (après
`export uiwpcli_PHP_FLAVOR=php8.5`, voir plus haut) :

```bash
cd ~/prod-optelya && wp maintenance-mode activate    # visiteurs et admin voient la page
wp maintenance-mode deactivate                       # à la fin de l'intervention
```

> En local, les erreurs PHP s'affichent (`WP_DEBUG_DISPLAY`) : la page 500
> n'apparaît qu'en préprod et en production.

## Rollback

`old_release/` contient `website/`, `config/`, `composer.json` et `wp-cli.yml`
de la release précédente : le pied de page affiche donc la bonne version après
un retour arrière.

```bash
cd ~/prod-optelya
rm -rf website config
cp -a old_release/website old_release/config old_release/composer.json old_release/wp-cli.yml .
ln -nsf "$PWD/shared/.env"      website/.env
ln -nsf "$PWD/shared/.htaccess" website/.htaccess
ln -nsf "$PWD/shared/uploads"   website/app/uploads
ln -nsf "$PWD/shared/cache"     website/app/cache
for p in shared/plugins/*/; do ln -nsf "$PWD/${p%/}" "website/app/plugins/$(basename "$p")"; done
[ -f shared/.htpasswd ] && ln -nsf "$PWD/shared/.htpasswd" website/.htpasswd
```

## Points d'attention

- **OPcache** n'est pas vidé par le déploiement : la commande de rechargement de
  PHP-FPM est en commentaire dans `deploy.yml`.
- **Le déploiement écrit en base** : `wp core update-db`, l'activation des plugins
  de `shared/plugins/`, puis `optelya_seed()` — le contenu initial et les
  migrations de contenu, chacune jouée une fois par environnement (option
  `optelya_…_seeded`). Aucun `search-replace`.
