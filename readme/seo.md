# Référencement (SEO)

Pas d'extension SEO : le thème gère seul le peu dont une page vitrine a besoin
(`inc/seo.php`, `inc/enums/OptelyaShareTags.php`). Audit technique du
05/11/2026 sur le site local ; ses corrections sont en 0.16.0. Audits SEO et
GEO (moteurs de réponse IA) du 08/11/2026 : corrections du code en 0.25.0.

## Ce qui se règle dans l'admin

*Réglages → Configuration* :

| Champ | Où il sort | Conseil |
| --- | --- | --- |
| Titre pour les moteurs de recherche (accueil) | `<title>` de l'accueil, onglet, `og:title` | 50 à 60 caractères, avec les mots que les clients cherchent. Vide : le nom du site |
| Description pour les moteurs de recherche | `<meta name="description">` et `og:description` **de l'accueil**, description de l'organisation dans les données structurées | 160 caractères conseillés, sans limite à la saisie. Vide : l'accroche. Une fiche solution prend sa **promesse** ; son titre est « Produit – Éditeur – Optelya ». Les autres pages n'ont pas de description tant que leur type n'en prévoit pas : mieux vaut rien que celle de l'accueil répétée |
| Image de partage | `og:image` (aperçu LinkedIn, Teams, messageries) | Recadrée automatiquement en **1200 × 630 px** (format `optelya-share`) : garder l'essentiel au centre. Texte alternatif renseigné dans la médiathèque. Une fiche solution montre son **visuel** à la place, s'il en a un. Vide : aperçu sans image |
| Profils de l'entreprise | `sameAs` des données structurées | Une adresse par ligne (LinkedIn, YouTube…). Dit aux moteurs et aux assistants IA qui est l'entreprise ; rien ne s'affiche |
| Logo de l'en-tête | `logo` des données structurées | — |

*Colonne de droite de chaque fiche (solution, éditeur, industrie) et de chaque
page sauf l'accueil, boîte « Référencement et partage »* (3.0.0) :

| Champ | Où il sort | Vide |
| --- | --- | --- |
| Titre | `<title>`, `og:title`, nom de la page dans les données structurées. Repris **tel quel**, sans « – Optelya » ajouté. 50 à 60 caractères conseillés, sans limite à la saisie : au-delà, Google coupe le titre | Titre automatique : « Optimus – Noesis Solutions – Optelya », « Sigmetrix : CETOL 6σ, EZtol… » |
| Description | `<meta name="description">`, `og:description`. 160 caractères conseillés, sans limite à la saisie | Promesse (solution), texte d'introduction (industrie), positionnement (éditeur) ; rien sur une page |
| Image | `og:image`, recadrée en 1200 × 630 px | Visuel de la fiche, sinon l'image de partage du site |

Deux solutions se distinguent donc déjà au partage par leur nom, leur promesse
et leur visuel ; la boîte sert à écrire autre chose pour un réseau.

## Ce que fait le thème

| Mesure | Détail |
| --- | --- |
| Open Graph et Twitter | Sur l'accueil, les pages et les listes construites, pas sur la 404 ni la recherche |
| Données structurées | JSON-LD sur chaque page : `Organization` (logo, description, `areaServed`, `sameAs`) + `WebSite`. Sur une page du catalogue (fiche solution, industrie, éditeur, liste des solutions et des industries), en plus : `WebPage` (`CollectionPage` pour une liste) et `BreadcrumbList` (le fil d'Ariane visible, même fonction `optelya_catalog_breadcrumb()`) ; ce que la page présente (`optelya_main_entity()`) : `Product` fabriqué par l'éditeur sur une solution, `Event` (dates à l'heure de Paris, lieu, organisateur) sur un événement, `Article` sur une étude, publié par Optelya mais **sans auteur**, sa source en `citation`. `Product` plutôt que `SoftwareApplication` : la « Formation ISO GPS » n'est pas un logiciel. Sans prix ni avis, il n'ouvre **pas** de résultat enrichi : la Search Console peut le signaler, sans conséquence sur le classement. Bloc de données, non exécuté : la CSP `script-src 'self'` ne s'y applique pas |
| Pages indexées et sitemap | `optelya_indexed_post_types()` : les **pages** et chaque type dont le gabarit existe (`optelya_built_types()` : aujourd'hui **solutions**, **industries**, **éditeurs**, **études de cas** (5.2.0), **événements**), avec leurs listes construites **et non vides** (**`/solutions/`**, **`/industries/`**, **`/etudes-de-cas/`**, **`/evenements/`**, ajoutées au sitemap par un fournisseur `archives`). La page d'un type sans gabarit répond **404** : WordPress montrait une page avec son seul titre (constaté le 12/12/2026). Une liste sans contenu publié (tout en relecture) répond **404**, sort du sitemap et n'est plus liée (fil d'Ariane, « Toutes les solutions ») ; elle revient seule à la première publication. **Livrer le gabarit d'un type suffit à l'indexer** : rien à déclarer. Ni comptes (l'URL `/author/admin/`, en 404, aurait exposé l'identifiant), ni catégories |
| Tous les événements | `/evenements/tous/` montre l'année en cours (ou la dernière qui a des événements) ; chaque autre année a sa propre adresse canonique (`?annee=2025`) et son titre (« Tous les événements : 2025 »). Une année sans événement répond **404**. Un événement sans jour valide aussi. |
| Archives de dates, catégories, étiquettes, flux, pages de médias | Réponse **404** : le site n'a pas de blog, elles ne faisaient que dupliquer ou appauvrir le contenu. Les « pages » des listes (`/solutions/page/2/`) aussi : une liste tient sur une page, sauf celle des études (5.3.0) : 12 par page, chaque page indexée avec sa propre adresse canonique (`/etudes-de-cas/page/2/`), une page au-delà de la dernière en **404**. `/page/2/` est redirigé (301) vers l'accueil par WordPress (constaté le 14/12/2026). Sans aucune liste en ligne, le sitemap des listes sort de l'index au lieu d'y figurer vide (3.6.1). |
| Listes | Titre = titre principal de l'en-tête ; description = introduction de l'en-tête ; adresse canonique sans paramètre (`/solutions/?enjeu=…` → `/solutions/`), que WordPress n'écrit pas pour une liste. La liste des études **filtrée** (`?industrie=`, `?logiciel=`, `?enjeu=`, `?recherche=`) est en `noindex` : ses liens restent suivis |
| Fiches industrie et éditeur | Titre d'un éditeur = son nom et ses logiciels ; description = texte d'introduction (industrie) ou positionnement (éditeur) ; image de partage = leur visuel |
| Recherche | Garde le `noindex` du cœur |
| `<head>` allégé | Plus de liens de flux, oEmbed, REST, shortlink (ni en en-têtes HTTP) |
| Retour du formulaire | `?contact=…` en `noindex` |

## Adresse unique

`https://optelya.fr`, sans `www`. Le `.htaccess` (depuis la 1.0.0) redirige
en **301**, en une seule étape, `http://` et `www.` vers cette adresse, chemin
et paramètres conservés. La règle ne vise que `optelya.fr` : le site local
n'est pas touché. HSTS impose ensuite le https au navigateur (voir
[`securite.md`](securite.md)).

`www.optelya.fr` est aussi redirigé par le panneau IONOS, mais en **302** :
le relier à l'espace web à la place laisse la règle du `.htaccess` répondre
en 301.

## Indexation selon l'environnement

`DISALLOW_INDEXING` (`config/environments/development.php` et
`staging.php`) force `noindex, nofollow` et ferme le sitemap. En production, la
constante n'est pas définie : le site devient indexable. **La protection par
mot de passe de la préproduction ou de la production, elle, bloque tout** : à
lever à la mise en ligne.

## Avant la mise en ligne (contenu, dans l'admin)

- Supprimer les contenus de démonstration de WordPress : l'article « Hello
  world! », la page « Sample Page » (sinon listée dans le sitemap) et le
  commentaire de démo. Fermer les commentaires par défaut (*Réglages →
  Discussion*).
- Définir l'**icône du site** (512 × 512 px, *Apparence → Personnaliser →
  Identité du site*) : sans elle, `/favicon.ico` redirige vers le logo de
  WordPress.
- Renseigner l'image de partage, les visuels des fiches solution et les
  profils de l'entreprise (LinkedIn), et relire titre et description, avec
  les mots « simulation », « optimisation », « tolérancement ».
- Faire pointer les cartes « Quel est votre enjeu ? » et les menus vers les
  fiches solution : aujourd'hui, aucune n'est reliée depuis l'accueil, et les
  robots (moteurs comme assistants IA) découvrent les pages par les liens.
- Dire en toutes lettres qui est Optelya pour chaque éditeur (« distributeur en
  France de… », statut exact à faire valider par le client) : sans cette
  phrase, un assistant IA ne peut pas répondre « qui distribue RecurDyn en
  France ? ».
- Remplacer les contenus provisoires (« [délai à fournir] », « [adresse à
  fournir] », légende de maquette du visuel d'accueil).
- Créer les pages légales et faire pointer les liens vers de vraies pages
  (voir [`accessibilite.md`](accessibilite.md)).

## Mise en ligne (serveur)

Dans `shared/.env` : `WP_ENV='production'` (`staging` force `noindex`), puis
retirer le bloc `AuthType Basic` de `shared/.htaccess` et vider le cache
(`wp rapkalin-cache flush`). Reporter dans `shared/.htaccess` la règle de
redirection et la ligne HSTS du fichier versionné.

## À vérifier en production

- `curl -s https://optelya.fr/ | grep robots` : pas de `noindex`.
- `curl -s https://optelya.fr/robots.txt` : la ligne `Sitemap:` apparaît.
- `/wp-sitemap.xml` : seulement les pages voulues (accueil, pages, fiches
  solution ; pas « Sample Page »).
- `curl -I http://optelya.fr/` et `curl -I https://www.optelya.fr/` : 301
  vers `https://optelya.fr/`.
- Search Console : propriété, envoi du sitemap, inspection de l'accueil, test
  des résultats enrichis. Bing Webmaster Tools aussi (ChatGPT Search et
  Copilot s'appuient sur son index).
- Aperçus de partage : inspecteur de publication LinkedIn
  (`linkedin.com/post-inspector`), débogueur de partage Facebook. Ils mettent
  l'aperçu en cache : y relancer l'analyse après un changement d'image.
  **La protection par mot de passe empêche tout aperçu** : à tester après
  l'avoir levée.

## Moteurs de réponse IA (GEO)

Seule règle officielle (Google, documentation des fonctionnalités IA) : rien
de plus que le SEO — laisser explorer, relier les pages, garder le contenu en
texte, des données structurées conformes au contenu visible. Aucun robot IA
n'est bloqué (ni `robots.txt`, ni `.htaccess`, ni le cache), et tout le contenu
est dans le HTML servi. Bloquer l'entraînement (GPTBot, ClaudeBot,
Google-Extended) est une décision d'affaires, pas technique : cela ne retire
pas le site de ChatGPT Search (OpenAI le documente). Pas de `llms.txt` : aucun
moteur ne déclare le lire.

## Au-delà du technique

Une page d'accueil seule ne se positionnera pas sur chaque besoin ni chaque
éditeur (≈ 480 mots aujourd'hui). Le levier suivant est éditorial : une page
par enjeu (optimisation, tolérancement, simulation multicorps), par éditeur,
et les études de cas.
