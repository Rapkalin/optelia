# Contribution du contenu

Le contenu de la page d'accueil se modifie depuis l'administration. Restent
dans le code les chaînes d'interface et le formulaire (voir
[Ce qui reste dans le code](#ce-qui-reste-dans-le-code)).

| Quoi | Où |
| --- | --- |
| Sections de l'accueil | *Pages → Accueil → Modifier* |
| Logo et couleur de fond de l'en-tête, accroche, titre et description pour les moteurs de recherche, image de partage, profils de l'entreprise (LinkedIn…), bouton de l'en-tête, titre de la colonne contact, adresse, message « bientôt disponible » | *Réglages → Configuration* — sans logo, le nom du site s'affiche |
| Pages d'erreur (404, 500) et page de maintenance : titres, textes, boutons | *Réglages → Configuration*, onglet « Pages d'erreur ». Les cartes de la 404 se font seules, une par liste en ligne ; leur texte est l'introduction de la liste. Avant une intervention prévue, écrire l'heure de retour dans le texte de maintenance |
| Page Contact (`/contact/`) et page « Demande envoyée » atteinte après une demande : en-tête, titre du formulaire, études proposées | *Pages → Contact* et *Pages → Demande envoyée* (5.4.0). Elles ne vont pas à la corbeille |
| Toute autre page (Services, Formation…) : en-tête, visuel facultatif, blocs au choix | *Pages → Ajouter* — voir [Une page flexible](#une-page-flexible-550) |
| Adresse qui reçoit les demandes du formulaire de contact, et leurs compteurs par mois | *Contact → Configuration* et *Contact → Tableau de bord* — administrateurs et éditeurs seulement |
| Liens de l'en-tête et du pied de page, et lesquels sont « bientôt disponibles » | *Apparence → Menus* — voir [Une section pas encore construite](#une-section-pas-encore-construite) |
| Logiciels, éditeurs, industries, études de cas, enjeux | *Solutions*, *Éditeurs*, *Industries*, *Études de cas* — voir [Le catalogue](#le-catalogue) |
| Panneaux « Ce qu'Optelya ajoute » | **Sur chaque fiche**, solution ou éditeur, dans son bloc « Ce qu'Optelya ajoute » (titre et panneaux). Depuis la 5.0.0, une solution ne reprend plus ceux de son éditeur : elle a reçu sa copie. **Tout est facultatif** (lecteur, titre ou texte d'un apport) : seul ce qui est rempli s'affiche, un bloc vide ne s'affiche pas |
| Textes des listes (solutions, industries, études de cas, agenda, tous les événements) | *Solutions*, *Industries*, *Études de cas* ou *Événements* → **Textes de la liste** — voir [Une liste se saisit sur sa page](#une-liste-se-saisit-sur-sa-page-500) |

Ces trois écrans sont ouverts au rôle **Éditeur Optelya**. Le **Contributeur
Optelya** gère ses propres pages et médias et *Réglages → Configuration* : ni
l'accueil (qui appartient à l'administrateur), ni les menus — voir
[`roles.md`](roles.md).

> **Couleur de l'en-tête** : le texte passe seul en foncé ou en blanc, selon ce
> qui se lit le mieux. Une teinte moyenne, sur laquelle aucun des deux
> n'atteint 4,5:1, est refusée à l'enregistrement avec le contraste mesuré
> (`inc/enums/OptelyaHeaderColor.php`). Éviter les orangés : le bouton
> « Parler à un expert » se confondrait avec le fond.

## Les sections de l'accueil

Ce sont les **layouts d'un champ de contenu flexible** ACF : un contributeur les
ajoute, les réordonne et les supprime au glisser-déposer, dans un seul
formulaire. L'éditeur de blocs est **coupé** sur cette page (`inc/editor.php`) :
deux surfaces de saisie, c'est la garantie d'en remplir une mauvaise.

| Section | Ce qu'elle porte |
| --- | --- |
| **Promesse (hero)** | Surtitre, titre `h1`, texte, deux liens, vidéo, image d'attente, légende |
| **Enjeux et secteurs** | Titre, intro, cartes (icône, titre, texte, logiciels, lien), phrase d'aide, pastilles de secteur |
| **Résultats chiffrés** | Titre, intro, lien « toutes les études », cartes chiffrées |
| **Apports par lecteur** | Titre, panneaux (lecteur, fond sombre, apports) |
| **Références (logos)** | Titre, intro, logos (image et nom de l'entreprise, lu par les lecteurs d'écran ; pas cliquables), défilement automatique activé ou non, **visible seulement en prévisualisation** (5.9.0 : bloc masqué aux visiteurs, le reste de la page en ligne) |
| **Contact** | Titre, intro, étapes, mention sous le formulaire |

**Chaque section ne peut figurer qu'une fois** (`max: 1`) : elle porte l'ancre
que visent les menus (`#enjeux`, `#expert`…). Une section supprimée laisse ses
liens de menu sans cible : les retirer aussi dans *Apparence → Menus*.

**Le hero est obligatoire** (`min: 1`) et son titre est le `h1` de la page : le
laisser **en tête**. ACF ne sait pas imposer la position ; placé plus bas, le
`h1` arriverait après des `h2`. Les titres de section sont obligatoires ; un
champ facultatif laissé vide n'affiche rien, pas même un bloc vide.

**Les menus** sont rendus à plat (pas de sous-menu dans la maquette) ; l'option
« Ouvrir dans un nouvel onglet » d'un lien est respectée.

**Nouvel onglet.** Un lien qui ouvre un nouvel onglet le dit : flèche ↗ à
l'écran, « (nouvel onglet) » lu par les lecteurs d'écran
(`components/new-tab.php`, critère RGAA 13.2). C'est le cas du lien
d'inscription d'un événement chez l'organisateur ; un lien vers une page du
site s'ouvre dans la même page.

**Le hero et sa vidéo.** Boucle MP4 ou WebM téléversée en médiathèque — aucun
service tiers, donc aucun cookie. Elle démarre seule, sauf si le visiteur a
demandé moins d'animations : il voit alors l'image d'attente et peut lancer la
lecture. Sans vidéo ni image, l'emplacement réservé de la maquette s'affiche.

**Les références (4.2.0).** Les logos défilent dans une rangée, en PNG, JPG
ou WebP (WordPress refuse le SVG, qui peut contenir du script). Le visiteur la
fait toujours défiler lui-même : flèches, glisser à la souris, doigt, clavier
(flèches gauche et droite une fois la rangée sélectionnée). **Défilement
automatique** coché : la rangée avance seule, en boucle (les logos sont suivis
d'une copie masquée aux lecteurs d'écran), et s'arrête au survol des logos,
au focus clavier sur la rangée, quelques secondes après une manipulation, et
avec le bouton pause (RGAA 13.8) ; le bouton lecture la relance aussitôt. Jamais pour le visiteur qui a demandé moins d'animations, ni
quand tous les logos tiennent à l'écran. Code : `components/scroller.php`,
`assets/scripts/scroller.js`.

**Les icônes des cartes** sont une liste fixée par le thème
(`OptelyaIcon::issueChoices()`) : le contributeur choisit un nom, jamais un
fichier.

### Ce qui reste dans le code

| Quoi | Pourquoi |
| --- | --- |
| Champs, libellés, mention « (facultatif) », bouton et messages du formulaire | Contrat du traitement de l'envoi — voir [`contact.md`](contact.md) |
| Textes de l'emplacement réservé du hero (« Visuel éditeur… ») | Affichés seulement sans vidéo ni image |
| Numérotation « 01 » | Présentation |
| « Version %s », libellés ARIA, « Aller au contenu » | Chaînes d'interface, traduisibles (`__()`) |

## Une section pas encore construite

Un lien de menu peut viser une page qui n'existe pas encore. Plutôt que de
mener nulle part, on le coche **« Section bientôt disponible »** dans
*Apparence → Menus* (déplier le lien) :

- le menu affiche **« Bientôt »** à côté du lien : le visiteur est prévenu avant
  de cliquer ;
- un clic ouvre un court message, avec un bouton vers le formulaire de contact
  (celui de la page s'il y en a un, sinon celui de l'accueil, comme le bouton de
  l'en-tête) ;
- sans JavaScript, le lien mène directement au formulaire : jamais d'impasse ;
- le titre et le texte du message se règlent une fois pour tout le site dans
  *Réglages → Configuration* ; vides, ils valent « Bientôt disponible » et
  « Cette section est en cours de construction. En attendant, nos experts
  répondent à vos questions. ».

**À décocher dès que la page existe**, en mettant sa vraie adresse dans le lien.
Le dispositif sert le temps de construire le site, pas durablement.

> Les **mentions légales**, la **politique de confidentialité** et la page
> **cookies** sont des obligations : elles peuvent être « bientôt disponibles »
> avant la mise en ligne, jamais après.

Côté code : champ `coming_soon` des liens de menu
(`acf-json/group_optelya_menu_item.json`), `components/coming-soon-link.php`,
`components/coming-soon-dialog.php` (un `<dialog>` natif, écrit une seule fois,
seulement si la page a un tel lien), `assets/scripts/coming-soon.js`, textes par
défaut dans `inc/enums/OptelyaComingSoon.php` (`tests/Unit/ComingSoonTest.php`).

## Le sous-menu « Solutions »

Dans *Apparence → Menus*, la case **« Sous-menu des solutions »** d'un lien de
l'en-tête lui ajoute un bouton (chevron) qui ouvre la liste des **éditeurs et
de leurs solutions**, remplie toute seule depuis les contenus publiés, et un
lien « Toutes les solutions ». Le lien lui-même mène toujours à sa page : à
cocher sur « Solutions », relié à `/solutions/`. Sans JavaScript, le bouton
n'apparaît pas et le lien mène à la liste.

Un « ▾ » tapé à la fin d'un titre de menu est retiré : la flèche est dessinée
par le site là où il y a un sous-menu, et nulle part ailleurs (décision 1).

## Le catalogue

Cinq types de contenu, liés entre eux par des **relations** (on choisit un
élément dans une liste, on ne recopie jamais un nom) :

| Type | Adresse | Porte |
| --- | --- | --- |
| **Solution** (logiciel ou formation) | `/solutions/<nom>/` | éditeur, promesse, **phrase de carte**, visuel, bénéfices (facultatifs, autant que voulu), vidéo, études de preuve **ou** applications, industries, détails techniques, fiche PDF, bloc contact, libellés |
| **Éditeur** | `/editeurs/<nom>/` | positionnement (sous son nom, texte de sa carte), ancienneté (« développe ses logiciels depuis 1996 »), visuel, introduction du tableau des outils, vidéo, bloc contact, libellés |
| **Industrie** | `/industries/<nom>/` | accroche (sous le nom du secteur), texte d'introduction, visuel ; sa **carte** (phrase, exemples d'applications, étude citée) ; ses **enjeux et réponses** (titre, texte, logiciels, étude preuve) ; **autres études du secteur** (choisies, sinon automatiques) ; sans étude : titre, texte et cas proches ; vidéo ; bloc contact ; libellés |
| **Étude de cas** | `/etudes-de-cas/<nom>/` | résumé (sous le titre, sur les cartes), chiffre clé et ce qu'il mesure, client, source, solutions et industrie liées (publiées ou en attente de relecture, affichées une fois publiées), PDF en téléchargement direct, visuel ; puis ses blocs, libellés (5.2.0) |
| **Événement** | `/evenements/<nom>/` | type (webinaire, formation…), introduction, éditeur, **étiquettes**, **jours** (une ligne par journée : date, début, fin, programme du jour), lieu et précision, visuel, inscription (sur le site **ou** lien chez l'organisateur), date limite, **nombre de places**, **adresse qui reçoit les inscriptions** (saisie libre, pré-remplie) et **lien de connexion ou adresse précise**, envoyé aux seuls inscrits confirmés (inscription sur le site) ; puis ses blocs |

**Relier des fiches entre elles** (études mises en avant, éditeur d'une
solution, industrie d'une étude, cas proches, fiche d'un bloc de page
flexible…) : tout champ de liaison propose les fiches **publiées et en attente
de relecture**, jamais les brouillons, chacune suivie de son statut
(« — Publié » ou « — En attente de relecture »). On peut ainsi tout relier
avant de publier ; sur le site, une fiche liée n'apparaît qu'une fois publiée.
La **prévisualisation** montre aussi les fiches liées en attente de relecture
que le compte peut modifier (`optelya_is_shown()`, `inc/catalog.php`) (5.6.3).
Une fiche liée s'affiche toujours : une étude sans chiffre clé montre son titre,
les industries d'une solution s'affichent avec ou sans études (5.6.5).
La règle s'applique à tout le site, y compris aux champs ajoutés plus tard
(`optelya_linkable_statuses()`, `inc/content-types.php`) (5.6.1).

La taxonomie **Étiquettes** (*Événements → Étiquettes* : « Gratuit », « En
anglais »…) est une liste tenue par l'administrateur et l'éditeur ; on les
coche sur l'événement, sans pouvoir en créer depuis la fiche.

La taxonomie **Enjeux** (optimiser, données, tolérances, mécanismes) classe
solutions et études ; elle n'a pas de page publique. Son **nom** est le bouton
du filtre de la liste des solutions et le titre du bloc, sa **description**
l'introduction du bloc, son **ordre d'affichage** l'ordre des boutons.

### Ce qui reste commun : *Événements → Réglages*

| Écran | Onglets |
| --- | --- |
| **Événements → Réglages** | *E-mails* (« demande reçue », « place confirmée », rappel, « inscription annulée », pied commun) · *Annulation* (page du lien personnel : en-tête, deux cases, messages « c'est fait » et lien sans effet) |

Les réglages des solutions et des industries n'existent plus (5.0.0) : leurs
textes sont sur chaque fiche ou sur la page de sa liste.

Dans un texte, **« {nom} »** est remplacé par le nom de la fiche :
« {nom} en situation » devient « Sigmetrix en situation » ; **« {éditeur} »**,
par l'éditeur de la solution (« Découvrir les autres solutions {éditeur} »).

**Un même élément se saisit partout de la même manière** : l'en-tête d'une liste
(surtitre, titre, introduction, bouton, lien), un titre de section (titre,
introduction), le bandeau d'aide (phrase, lien, pastilles), le visuel et la
vidéo d'une fiche sont des **composants de champs** définis une seule fois
(`acf-json/group_optelya_part_*.json`, groupes inactifs) et **clonés** là où ils
servent. Changer un libellé ou une consigne dans le composant le change sur
tous les écrans. Le visuel et la vidéo de l'éditeur et de l'industrie
reprennent les noms de champs de la solution.

**Une animation dans l'en-tête = le champ « Vidéo du visuel »** (5.7.0) : MP4 ou
WebM, sans son, 2 Mo au plus conseillés ; l'image devient son affiche. Jamais une
image animée (WebP, GIF) : très lourde, et sans bouton pause.

**Le visuel d'en-tête s'affiche toujours en entier** (5.6.9) : jamais rogné, avec
des bandes s'il n'a pas la forme du cadre (16/10). Seule la vidéo de l'accueil
remplit son cadre.

### Une fiche se saisit sur elle-même (4.0.0)

**Règle décidée le 14/12/2026 : pas de texte commun à plusieurs fiches.** Tout
ce qu'une page affiche se saisit sur cette page. Seuls les e-mails des inscrits
et la page d'annulation (le lien personnel de chaque e-mail) restent communs,
dans *Événements → Réglages*.

- **Fiche événement** : ses titres et messages (programme, inscription, étapes,
  case « être recontacté », mention RGPD, demande reçue, complet, inscriptions
  closes, inscription chez l'organisateur, événement terminé, autres
  événements, titre du bloc contact) sont dans l'accordéon **« Textes de la
  page »**, en bas de la fiche. Seuls ceux du mode d'inscription choisi
  s'affichent.
- **Informations clés** (Date, Horaires, Lieu, Places, Inscriptions) : calculées
  par le site ; l'option *Masquer les informations clés* retire le bandeau de la
  page (avec l'éditeur et les étiquettes), pas des cartes ni de l'agenda (5.1.0).
- **Pré-remplis** : une nouvelle fiche arrive avec les textes de départ
  (`optelya_event_text_defaults()`, `inc/seed-catalog-pages-data.php`), à
  adapter. Champs : `OptelyaEventText`, testés par
  `tests/Unit/EventTextTest.php`.
- **Migration** : au déploiement de la 4.0.0, chaque fiche existante a reçu ce
  que disaient les réglages, puis ces réglages ont été supprimés
  (`optelya_seed_event_texts()`, une fois par environnement).

### Fiches solution, éditeur et industrie : tout sur la fiche (5.0.0)

La règle du 14/12/2026 vaut pour toutes les fiches :

- **Titre de section** (titre, introduction) : dans chaque bloc qui en a un
  (bénéfices, démonstration, preuves, autres solutions, détails techniques,
  outils, études chiffrées, enjeux, chiffres du secteur, études et vidéo). Le
  libellé des industries et le lien vers la fiche produit sont dans leur bloc.
- **Liens de l'en-tête** : en haut de la fiche (lien vers les preuves, vers les
  outils, vers les études ou les cas proches).
- **Bloc Contact** : titre, introduction, étapes et mention, sur chaque fiche
  (avant, l'introduction, les étapes et la mention venaient de l'accueil).
- **Libellés** : les mots des boutons, liens et faits clés (« Lire l'étude »,
  « Voir les {n} solutions {éditeur} », « {n} places restantes », « Date »,
  « Lieu »…), dans l'accordéon **« Libellés »** en bas de la fiche. Entre
  accolades, ce que le site remplace (un nombre, un nom, une date). **Un libellé
  vidé reprend celui de départ**, affiché en gris : jamais de bouton vide.
  Liste et valeurs de départ : `OptelyaLabel` (`inc/enums/OptelyaLabel.php`),
  testés par `tests/Unit/LabelTest.php`. Restent dans le code les textes lus
  par les seuls lecteurs d'écran, les messages d'erreur et le formulaire.
- **Pré-remplis** : une nouvelle fiche arrive avec ses blocs, ses titres, son
  bloc contact et ses libellés de départ, à adapter.
- **Migration** : au déploiement de la 5.0.0, chaque fiche a reçu ce que
  disaient les réglages (et l'accueil pour le bloc contact), puis ces réglages
  ont été supprimés (`optelya_seed_page_texts()`, `optelya_seed_labels()`, une
  fois par environnement). Le site s'affiche à l'identique.

### Une liste se saisit sur sa page (5.0.0)

Chaque liste a sa page dans *Pages* : « Solutions », « Industries »,
« Études de cas » (5.3.0), « Événements » (agenda et tous les événements). On l'ouvre par **Textes de la
liste**, dans le menu du type. Elle porte l'en-tête, les titres de section, le
bandeau d'aide, le bloc contact, les libellés de la liste et son
« Référencement et partage ».

- Elle **n'a pas d'adresse à elle** : son lien mène à la liste, son adresse
  propre y renvoie (301) et elle n'est pas dans le plan du site.
- Elle **ne se supprime pas** (corbeille refusée) : la liste n'aurait plus de
  textes.
- Elle appartient à l'administrateur, comme l'accueil : **l'éditeur et
  l'administrateur** la modifient, pas le contributeur.
- Créée et remplie par `optelya_seed_list_pages()` (`inc/list-pages.php`) avec
  ce que disaient les réglages.

### Une fiche : un en-tête fixe, puis des blocs (3.0.0)

Comme l'accueil, une fiche se saisit dans **un seul formulaire, sans onglets** :

1. **En haut, les champs fixes** : ce que montre l'en-tête (titre principal,
   promesse ou accroche, visuel) et ce que le site lit **hors de la page** —
   l'éditeur, la phrase et la preuve de carte, les études mises en avant d'une
   solution (preuve de sa carte dans la liste). Ils ne bougent pas : le titre
   principal doit rester en tête, et ACF ne sait pas imposer la position d'un
   bloc.
2. **Puis « Blocs de la page »** : un bloc par section, qu'on **glisse** pour
   changer sa place, qu'on retire ou qu'on rajoute (« Ajouter un bloc »).

**Chaque type a ses propres blocs**, jamais mélangés :

| Type | Blocs, dans l'ordre par défaut |
| --- | --- |
| Solution | Bénéfices · Démonstration · Preuves (applications et industries ; les études viennent du champ fixe) · Autres solutions de l'éditeur · Ce qu'Optelya ajoute · Détails techniques · Contact |
| Éditeur | Outils · Études chiffrées · Démonstration · Ce qu'Optelya ajoute · Contact |
| Industrie | Vos enjeux, nos réponses · Chiffres de l'industrie · Études et vidéo · Contact |
| Étude de cas | Problème, solution, résultat · Le regard d'Optelya · Détails techniques · Étude complète (PDF) · À lire aussi · Contact |
| Événement | Aucun au départ, au choix : Texte · Image et texte · Vidéos (une ou deux) · Carrousel d'images — **chacun peut revenir plusieurs fois** |

- **Chaque bloc ne figure qu'une fois** : certains portent l'ancre que vise un
  lien (le lien secondaire de l'en-tête, le bouton « Parler à un expert »).
- **Un bloc automatique** (autres solutions, outils, études chiffrées) n'a
  rien à saisir : on choisit seulement sa place. Le bloc le dit dans l'admin.
  « Ce qu'Optelya ajoute » se saisit sur chaque fiche, solution ou éditeur
  (titre et panneaux) ; vide, le bloc ne s'affiche pas.
- **Un bloc vide ne s'affiche pas** (pas de vidéo, pas de détail…), et le fond
  alterné se recale sur les blocs affichés, quel que soit leur ordre : le
  contributeur ne choisit jamais la couleur.
- **Une nouvelle fiche s'ouvre avec tous ses blocs**, dans l'ordre par défaut ;
  une fiche dont on a retiré tous les blocs reste vide.
- **Sans bloc Contact**, le bouton « Parler à un expert » de l'en-tête mène au
  formulaire de l'accueil ; le lien secondaire de l'en-tête disparaît si le
  bloc qu'il vise est retiré.

**Un événement** se lit tout seul à partir de ses jours : l'agenda le montre
jusqu'à la fin de son dernier jour (heure de Paris), puis parmi les passés
(sans lien). Sa fin de page dépend de l'inscription : formulaire sur le site
(3.4.0, voir [Inscriptions aux événements](contact.md#inscriptions-aux-événements)),
bouton vers le site de l'organisateur, ou, une fois la date limite ou le début
passés, « inscriptions closes » et le bloc contact ; « complet » quand le
nombre de places est atteint.
*Tous les événements* (`/evenements/tous/`) les classe par année
(`?annee=2025`) ; une année sans événement répond « page introuvable ».

**Avant de publier un événement en attente de relecture**, le lien « Voir dans
l'agenda (aperçu) » de l'encadré *Publier* ouvre l'agenda (`/evenements/?apercu=1`)
avec sa frise, cet événement compris, marqué « En attente de relecture » (5.6.0).
Seuls les comptes qui modifient les pages y ont accès, chacun pour les
événements qu'il peut modifier ; l'aperçu n'est ni indexé ni mis en cache. Il
s'ouvre même si aucun événement n'est encore publié (5.6.8).
« Prévisualiser » sur la page *Pages → Événements* ouvre le même aperçu (5.6.9).

**Avant de publier le catalogue**, « Prévisualiser » sur les pages Solutions,
Industries et Études de cas montre de même la liste avec ses fiches en attente
de relecture (5.6.10), jamais les brouillons (`optelya_is_list_preview()`).

**Les prochains types de contenu suivent la même règle** (service…) :
en-tête fixe, puis leurs propres blocs — voir [Ajouter un type à
blocs](#ajouter-un-type-à-blocs).

### Une page flexible (5.5.0)

Toute page de *Pages* autre que l'accueil, les pages de liste et les pages
Contact est une **page flexible** (gabarit G7, `page.php`) : un en-tête (surtitre,
titre, texte, deux liens), un **visuel facultatif** (sans lui, l'en-tête prend
toute la largeur), puis des blocs au choix. **Aucun bloc n'est imposé** ; une
page neuve n'en a aucun.

Le menu « Ajouter un bloc » propose **tous les blocs des autres pages**, avec
les mêmes champs, rangés en 5 catégories que porte leur nom :

| Catégorie | Blocs |
| --- | --- |
| Textes et médias | Texte · Image et texte · Vidéos · Carrousel d'images · Démonstration · Le regard d'Optelya |
| Arguments | Enjeux et industries · Bénéfices · Apports par lecteur · Ce qu'Optelya ajoute · **Cartes titre et texte** (le bloc « Vos enjeux, nos réponses » d'une industrie) · Problème, solution, résultat · Détails techniques |
| Preuves | Résultats chiffrés · Références (logos) · Preuves · Études chiffrées · Chiffres de l'industrie · Études et vidéo · À lire aussi · Étude complète (PDF) |
| Catalogue | Outils · Autres solutions de l'éditeur |
| Contact | Contact |

- **Un bloc qui montre les données d'une fiche** (les preuves d'une solution,
  les outils d'un éditeur, les chiffres d'une industrie, le PDF d'une étude…)
  porte entre parenthèses le type de fiche et demande laquelle. Les fiches
  publiées et en relecture sont proposées ; le bloc ne s'affiche qu'une fois la
  fiche publiée.
- Un bloc repris de l'accueil ou d'une fiche ne figure **qu'une fois** par page
  (il porte une ancre) ; ceux des événements (texte, image et texte, vidéos,
  carrousel) peuvent revenir.
- **Avec un bloc Contact**, le bouton « Parler à un expert » de l'en-tête mène
  au formulaire de la page.
- Les blocs repris de l'accueil gardent leur fond ; les autres alternent seuls.
- **Des sous-blocs côte à côte** (page Services) : bloc « Cartes titre et
  texte », une ligne par carte, autant que voulu ; logiciels et étude restent
  facultatifs.
- **Texte long** (blocs Texte, Image et texte, et cartes) : une ligne vide
  sépare deux paragraphes, des lignes commençant par « - » forment une liste.

### Référencement et partage d'une page

Dans la **colonne de droite** de chaque fiche (et de chaque page sauf
l'accueil), la boîte **« Référencement et partage »** : titre, description et
image pour Google et pour l'aperçu d'un lien partagé (LinkedIn, Teams,
messageries). **Facultative** : vide, la page garde ses valeurs automatiques —
voir [`seo.md`](seo.md). L'accueil se règle dans *Réglages → Configuration*.

**Ce qui est calculé, pas saisi** :

- les **cartes des listes** : une solution par sa phrase de carte et sa preuve
  (le chiffre de sa première étude chiffrée, sinon « N études » à partir de 3),
  un éditeur par son positionnement, ses logiciels et son ancienneté, un
  secteur par sa carte ;
- le **filtre par enjeu** de la liste des solutions : un bouton par enjeu qui a
  des solutions publiées ; « Comparer les N outils <éditeur> » quand toutes les
  solutions d'un enjeu viennent du même éditeur ;
- les **filtres de la liste des études** : une liste par industrie, logiciel et
  enjeu cités par une étude publiée (avec leur nombre d'études, les plus cités
  d'abord ; un filtre sans choix n'apparaît pas), et une recherche dans le
  titre, le résumé, le chiffre, le client et la source. 12 études par page, les
  chiffrées d'abord ; sans résultat, 3 études proposées. Le titre de l'en-tête
  remplace {n} par le nombre d'études publiées ;
- sur une **fiche industrie** : ses chiffres (études chiffrées du secteur, 3 au
  plus), puis ses autres études : celles choisies dans le bloc « Études et
  vidéo » (champ *Autres études de l'industrie*, dans l'ordre, sans limite),
  sinon les études non chiffrées du secteur (3 au plus) ; sans étude publiée ni
  étude choisie, l'état « pas encore d'étude » et les cas proches choisis ;
- sur une **fiche événement** et ses cartes : la pastille de l'éditeur mène à
  sa fiche (`/editeurs/<nom>/`) ; la carte reste cliquable vers l'événement
  (son titre porte le lien, étendu à toute la carte) ;
- sur une **fiche éditeur** : le tableau de ses outils (ses solutions publiées,
  avec leur phrase de carte) et ses chiffres (études de ses logiciels) ;
- sur une **étude de cas** : « À lire aussi » montre les études choisies dans le
  bloc, sinon 3 études, de la même industrie d'abord, puis des mêmes solutions
  (`OptelyaCatalog::closestStudies()`). « Le regard d'Optelya » est obligatoire
  et signé (décision 15) : sans texte, le bloc ne s'affiche pas. Le client n'est
  affiché que sur les cartes chiffrées ;

- le fil d'Ariane : Accueil › liste du type de la fiche (Solutions, Éditeurs,
  Industries, Études de cas, Événements) › fiche, avec l'éditeur avant le nom
  d'une solution (5.6.7). Une étape sans page en ligne s'affiche sans lien :
  « Éditeurs » toujours, il n'y a pas de liste des éditeurs ;
- « Voir les 31 études Optimus » : nombre d'études publiées qui citent la
  solution ;
- la ligne « Un éditeur établi » des panneaux : l'ancienneté de l'éditeur, ou
  rien si elle n'est pas saisie (jamais de « à fournir » publié) ;
- « Découvrir les autres solutions <éditeur> » : les autres solutions publiées du
  même éditeur, avec leur **phrase de carte** (3 au plus ; au-delà, « Voir les N
  solutions » vers la page de l'éditeur) ; rien si l'éditeur n'en a pas d'autre.
  Remplace l'« aide au choix » saisie à la main (2.0.0) ;
- le texte d'introduction, les étapes et la mention du bloc contact : ceux de
  la fiche (5.0.0 ; avant, ceux de l'accueil).

**Études ou applications** : une solution qui a des études de preuve les
affiche ; sinon ses applications. Ses industries s'affichent dans les deux cas
(5.6.5). Le lien secondaire du hero
vise l'une ou l'autre.

**La vidéo de démonstration** ne se charge qu'au clic (MP4 ou WebM en
médiathèque, sous-titres WebVTT en français, transcription facultative).

**Titre et description pour les moteurs** : « Optimus – Noesis Solutions –
Optelya », et la promesse comme description (sinon celle du site).

Gabarits : `single-optelya_solution.php`, `single-optelya_industry.php`,
`single-optelya_vendor.php`, `archive-optelya_solution.php` (`/solutions/`) et
`archive-optelya_industry.php` (`/industries/`), `single-optelya_study.php`,
`archive-optelya_study.php` (`/etudes-de-cas/`). Pas de liste des éditeurs :
`/editeurs/` répond 404 ; on les atteint par la liste des solutions et les
fiches.

## Le contenu initial

`optelya_seed()` (`inc/seed.php`) pose la page d'accueil, les réglages et les
menus, mot pour mot depuis la maquette. Il est appelé par `bin/init.sh` et par
chaque déploiement, mais **ne s'exécute qu'une fois par environnement** : il
pose alors l'option `optelya_seeded`, et tous les appels suivants s'arrêtent
là. Un contributeur qui vide un menu ou retire l'accueil n'est jamais contredit
par le déploiement suivant (vérifié).

Pour rejouer l'amorçage volontairement : `dwp option delete optelya_seeded`
puis redémarrer le conteneur — seules les parties absentes sont recréées.

Le **catalogue** a sa propre garde, `optelya_catalog_seeded`
(`inc/seed-catalog.php`, données dans `inc/seed-catalog-data.php`) : 3 éditeurs,
4 enjeux, 5 industries, 8 solutions, 39 études. Seuls les **7 chiffres
vérifiés** dans un PDF d'étude sont posés ; les valeurs entre crochets restent à
fournir. Une ligne de répéteur doit porter les noms de ses sous-champs, sinon
ACF l'ignore sans erreur : `tests/Unit/SeedCatalogDataTest.php` le vérifie.

Les **textes des listes et des fiches industrie et éditeur** (2.1.0) ont leur
garde, `optelya_catalog_pages_seeded` (`inc/seed-catalog-pages-data.php`) : ils ne
remplissent **que les champs vides**, une fois, au déploiement — rien de ce qui
a été saisi n'est remplacé.

Les liens amorcés sont des URL absolues (`http://localhost:8040/#expert`) :
après un import de base d'un environnement à l'autre, passer
`wp search-replace` comme pour tout contenu WordPress.

## Modifier les champs (développeurs)

Les groupes de champs vivent en **JSON local** dans `acf-json/`, versionnés :
ils se modifient en local (*ACF → Groupes de champs*, visible en
`development` et `local` seulement), se relisent en diff et se committent.

### Ajouter une section

1. Créer `layouts/<nom>.php` : il lit ses sous-champs par
   `optelya_sub_field()` / `optelya_sub_text()` et rend le balisage.
2. Ajouter le layout au champ `sections` de
   `acf-json/group_optelya_homepage.json`, avec `"name"` **égal au nom du
   fichier** et `"max": "1"`.
3. Ajouter son contenu initial à `optelya_seed_sections()`.

`front-page.php` ne change pas : le nom du layout donne le gabarit, filtré par
une liste des fichiers présents (il vient de la base, il n'entre pas tel quel
dans un chemin).

`tests/Unit/HomepageLayoutsTest.php` échoue si un layout n'a pas de gabarit, si
un gabarit n'a pas de layout, ou si une section peut être ajoutée deux fois.

### Ajouter un bloc à une fiche

1. Ajouter le layout au champ `sections` du groupe du type
   (`acf-json/group_optelya_<type>.json`), `"max": "1"`.
2. Créer `layouts/<type>/<nom>.php` (ou `layouts/common/<nom>.php` si
   plusieurs types l'affichent de la même façon). Il reçoit dans `$args` les
   valeurs calculées par la fiche et ses propres champs sous `block` ; il ne
   rend rien quand il est vide et prend sa classe de fond par
   `$context['section_class']()`.

Le gabarit de la fiche (`single-optelya_<type>.php`) rend l'en-tête puis
`optelya_render_blocks()` (`inc/blocks.php`), qui choisit le fichier par le nom
du layout, filtré par la liste des fichiers présents. Les valeurs calculées par
la fiche viennent de `optelya_block_context()` (`inc/block-contexts.php`), que
la page flexible appelle aussi sur la fiche choisie dans le bloc.

3. Proposer le bloc à la page flexible : un cas dans
   `inc/enums/OptelyaFlexibleBlock.php`, avec sa catégorie et, s'il lit des
   données de la fiche, son type dans `source()`.
   `tests/Unit/FlexiblePageTest.php` échoue si un bloc manque, ou si un bloc
   qui lit une fiche ne la demande pas.

### Ajouter un type à blocs

Son groupe : les champs fixes sans onglet, puis un champ de contenu flexible
`sections` de clé `field_optelya_<type>_sections`, ses gabarits dans
`layouts/<type>/`. L'ajouter à la boîte de partage (`group_optelya_share.json`)
et au jeu de données `block types` de `tests/Unit/BlocksTest.php`, qui échoue
si un bloc n'a pas de gabarit, si un gabarit n'a pas de bloc, si le groupe a
des onglets ou si la boîte de partage manque. Un type du **catalogue** (chaque
bloc une fois, fiche neuve remplie de tous ses blocs) va aussi dans
`optelya_block_types()` et le jeu `catalogue types` ; l'événement, dont les
blocs se répètent et partent vides, n'y est pas.

### Le passage en blocs (3.0.0)

Avant la 3.0.0, les champs d'une fiche étaient à plat, en onglets.
`optelya_seed_blocks()` (`inc/seed-catalog.php`), appelé par l'amorçage à
chaque déploiement, range chaque fiche qui n'a pas encore de blocs : tous ses
blocs dans l'ordre par défaut — la page reste identique —, ses champs déplacés
dedans, puis les copies à plat supprimées. Une fiche qui a déjà ses blocs n'est
jamais touchée : le rejouer ne change rien. Vérifié en local : 16 fiches
converties, rendu identique avant et après, deuxième passage à 0. L'amorçage
d'un site neuf écrit encore les champs à plat (`optelya_seed_write()`) et
laisse ce passage les ranger.

### La garde ACF

ACF Pro est sous licence, hors du dépôt : un appel à `get_field()` sans garde
fait tomber la page en 500 dès qu'il manque. Passer par les enveloppes de
`inc/acf.php` (`optelya_field()`, `optelya_sub_field()`, `optelya_has_acf()`…).
`tests/Unit/AcfGuardTest.php` échoue si un fichier du thème appelle ACF sans
garde. Vérifié : ACF désactivé, la page répond 200 avec son en-tête et son pied
de page.
