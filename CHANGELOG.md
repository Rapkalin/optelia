# Journal des modifications

Une section par version. La version fait foi dans **`composer.json`** — c'est
elle que le pied de page du site affiche, via `optelya_site_version()`.

> **À tenir à jour à chaque livraison.** Voir la règle 7 de
> [`CLAUDE.md`](CLAUDE.md). Le test `tests/Unit/ChangelogTest.php` échoue si la
> version de `composer.json` n'a pas sa section ici.

Versions `0.x` : développement initial, avant la mise en ligne. La `1.0.0`
marque la mise en production, le 09/11/2026.

## 5.9.3

### Corrigé

- **Cookies de Google Analytics** : ils expirent six mois après la dernière
  visite, comme le choix du visiteur. Ils duraient 400 jours, plus que les 13 mois annoncés
  dans la politique de confidentialité.
- **Retrait de l'accord** : plus rien ne part vers Google, même en quittant la
  page où le visiteur change d'avis.

### Supprimé

- **Page Services, proposition** : le site ne recrée plus ce brouillon s'il est
  supprimé. Les pages existantes ne changent pas.

## 5.9.2

### Corrigé

- **Logos des références** : le bouton lecture relance le défilement tout de
  suite, à chaque fois. Il ne s'arrête plus au survol des boutons, seulement au
  survol des logos.

## 5.9.1

### Ajouté

- **Page Services, proposition** : un brouillon « Services – proposition » montre
  la mise en page demandée, avec quatre cartes comme sur les pages Industries. La
  page Services déjà créée n'est pas modifiée.

## 5.9.0

### Ajouté

- **Mentions légales** : la page est créée et publiée avec le texte d'Optelya.
- **Page Services** : préremplie avec les textes d'Optelya (quatre services en
  cartes, les études proposées, la méthode, « Parler à un expert »). Elle garde
  son statut, ou naît en brouillon ; une page qui a déjà des blocs n'est jamais
  modifiée.
- **Références de l'accueil** : une case « Visible seulement en
  prévisualisation » masque le bloc aux visiteurs sans toucher au reste de la
  page ; « Prévisualiser » le montre à qui peut modifier la page.
- **Listes** : dans un bloc Texte ou une carte, des lignes qui commencent par
  « - » forment une liste.

### Modifié

- **Politique de confidentialité** : le texte d'Optelya remplace le premier
  texte. Les deux pages légales sont liées en bas de chaque page.
- **Pages flexibles** : le bloc « Vos enjeux, nos réponses » s'appelle « Cartes
  titre et texte », pour le trouver sur une page Services.
- **Cartes** : les paragraphes d'un texte long sont conservés.

## 5.8.0

### Ajouté

- **Bandeau de cookies et mesure d'audience** : *Réglages → Cookies* permet de
  choisir Matomo ou Google Analytics 4. L'outil ne se charge que chez les
  visiteurs qui acceptent, et refuser est aussi simple qu'accepter. « Gérer mes
  cookies », en bas de chaque page, permet de changer d'avis. **Tant qu'aucun
  outil n'est configuré, rien ne change** : ni bandeau, ni cookie.
- **Politique de confidentialité** : la page, vide, reçoit un premier texte au
  déploiement, avec son titre et son adresse en français et un lien en pied de
  page. Une page déjà remplie n'est jamais modifiée.

## 5.7.2

### Modifié

- **Veille des vulnérabilités** : les anciens noms `WATCHA_*` ne sont plus lus,
  seuls `YOJIMO_TOKEN` et `YOJIMO_URL` comptent. Un envoi refusé dit maintenant
  s'il vient de Yojimo, du serveur web ou du réseau. Rien ne change sur le site.

## 5.7.1

### Modifié

- **Veille des vulnérabilités** : la liste des paquets déployés part vers Yojimo,
  le nouveau nom de Watcha. Rien ne change sur le site. Les anciennes variables
  `WATCHA_*` restent lues tant qu'elles existent sur GitHub.

## 5.7.0

### Ajouté

- **Vidéo d'en-tête** sur les solutions, éditeurs, industries, études, événements
  et pages : champ « Vidéo du visuel ». Elle remplace les images animées, qui
  tournaient sans bouton pause et pesaient jusqu'à 15 Mo. L'image sert d'affiche.
- **Données pour les moteurs** : un événement annonce ses dates, son lieu et son
  organisateur ; une étude de cas est décrite comme un article, avec sa source et
  ses solutions ; une solution est reliée à la fiche de son éditeur.

### Amélioré

- **Images plus légères** : les grandes tailles sont converties en WebP, pour les
  images déjà en ligne (au déploiement) comme pour les nouvelles. L'original et
  l'image de partage ne changent pas. Le navigateur choisit aussi une taille
  adaptée à la place réelle du visuel.

### Corrigé

- **Sous-menu « Solutions »** : il sortait de l'écran entre 960 et 1400 px depuis
  la publication de six éditeurs.
- Une page de liste au titre laissé vide affiche le nom de la liste, et un bloc
  contact sans titre n'affiche plus de titre vide.
- « Sous-titres français » ne s'affiche plus sur une vidéo sans sous-titres.
- La description d'une industrie reprend son accroche quand l'introduction est vide.

### Sécurité

- La liste des comptes n'est plus lisible par une variante de son adresse.
- L'adresse de connexion personnalisée n'est plus révélée par deux pages de
  WordPress (`rapkalin-security` 1.2.1). **À faire : changer `LOGIN_SLUG`.**
- Un lien est refusé dans le champ « Nom » des formulaires, les tentatives sont
  comptées par réseau en IPv6, et les commentaires sont fermés partout.
- Déploiement : actions tierces figées par empreinte, configuration du serveur
  retirée des journaux publics.

## 5.6.10

### Corrigé

- **Aperçu des listes** : « Prévisualiser » sur les pages Solutions, Industries
  et Études de cas montre la liste avec ses fiches en attente de relecture, même
  si rien n'est encore publié. Il répondait « page introuvable ». Les filtres et
  les pages suivantes des études restent en aperçu. Rien ne change pour les
  visiteurs.

## 5.6.9

### Corrigé

- **Visuels d'en-tête** (solutions, éditeurs, industries, pages) : l'image
  s'affiche en entier, elle n'est plus rognée. Des bandes apparaissent quand elle
  n'a pas la forme du cadre (choix validé par le client). La vidéo de l'accueil
  remplit toujours son cadre.
- **Aperçu de l'agenda depuis *Pages → Événements*** : « Prévisualiser » montre
  l'agenda avec les événements en attente de relecture, au lieu de « page
  introuvable ». Sans événement, l'aperçu affiche le message prévu.

## 5.6.8

### Corrigé

- **Aperçu de l'agenda** : le lien « Voir dans l'agenda (aperçu) » s'ouvre aussi
  quand aucun événement n'est encore publié. Il répondait « page introuvable ».
  Pour les visiteurs, l'agenda reste introuvable tant que rien n'est publié.

## 5.6.7

### Corrigé

- **Fil d'Ariane** : la page d'un éditeur affiche « Accueil › Éditeurs › nom »
  et non plus « Solutions ». Chaque fiche suit désormais une règle unique, tirée
  de son propre type. « Éditeurs » est sans lien : cette liste n'existe pas.
- Une solution publiée ne cite plus, dans son fil d'Ariane, son titre et ses
  données pour les moteurs, un éditeur encore en attente de relecture.

## 5.6.6

### Corrigé

- **Cartes d'étude** : une phrase saisie dans « Chiffre clé » (plus de
  12 caractères) s'affiche à la taille d'un titre de carte, et non plus en très
  grand. L'aide du champ rappelle d'y mettre un chiffre court.

## 5.6.5

### Corrigé

- **Fiche solution, industries liées** : elles s'affichent dès qu'elles sont
  choisies. Jusqu'ici, elles n'apparaissaient que si la solution avait des
  applications et aucune étude chiffrée.
- **Fiche solution, études mises en avant** : une étude sans chiffre clé
  s'affiche avec son titre et son résumé, au lieu de disparaître.
- Comme les autres liens : en prévisualisation, les fiches publiées et en
  attente de relecture ; sur le site, les fiches publiées seulement.

## 5.6.4

### Corrigé

- Script du filtre par enjeu : variable inutilisée retirée (alerte de l'analyse
  de code GitHub). Rien ne change à l'affichage.
- Vérification globale du code avant chaque commit (`bin/check.sh`) : le
  JavaScript, les styles et le code PHP inutilisé sont désormais contrôlés
  chez nous, au commit et avant tout déploiement.

## 5.6.3

### Corrigé

- **Prévisualisation d'une fiche ou d'une page** : les fiches liées encore en
  attente de relecture (éditeur, solutions, industries, études, fiche d'un bloc
  de page flexible) s'y affichent, telles qu'elles seront une fois publiées,
  et mènent à leur propre aperçu. Jusqu'ici, seules les fiches déjà publiées y
  apparaissaient. Chacun voit les fiches qu'il peut modifier ; rien ne change
  pour les visiteurs, et les brouillons restent masqués.

## 5.6.2

### Corrigé

- **Détails techniques** (fiches solution et étude de cas) : une ligne sans
  texte s'affiche comme un simple élément de liste, sans « + » ni clic. Seules
  les lignes qui ont un texte se déplient ; les deux peuvent se mélanger.

## 5.6.1

### Corrigé

- **Tous les champs qui relient des fiches** (études mises en avant d'une
  solution, son éditeur, ses industries, études et cas proches d'une
  industrie, éditeur d'un événement, fiche d'un bloc de page flexible…)
  proposent désormais les fiches publiées **et en attente de relecture**,
  jamais les brouillons. Jusqu'ici, seule la fiche étude le faisait : avec un
  catalogue encore en relecture, les autres champs restaient vides.
- Chaque fiche proposée est suivie de son statut : « Publié » ou « En attente
  de relecture ».
- Sur le site, une fiche liée n'apparaît qu'une fois publiée, l'éditeur d'une
  solution compris.

## 5.6.0

### Ajouté

- **Aperçu de l'agenda** : sur un événement en attente de relecture, le lien
  « Voir dans l'agenda (aperçu) » de l'encadré *Publier* ouvre la page
  Événements avec sa frise telle qu'elle sera une fois l'événement publié. Les
  événements en relecture y portent la pastille « En attente de relecture » et
  mènent à leur aperçu. Réservé aux comptes qui modifient les pages (chacun
  voit ceux qu'il peut modifier) ; les visiteurs ne voient rien de changé, et
  l'aperçu n'est pas indexé.

## 5.5.0

### Ajouté

- **Page flexible** (gabarit G7) : toute page de *Pages* autre que l'accueil,
  les listes et les pages Contact se compose d'un en-tête, d'un visuel
  facultatif et de blocs au choix, sans bloc imposé.
- Ses blocs sont **tous ceux des autres pages**, avec les mêmes champs, rangés
  par catégorie : Textes et médias, Arguments, Preuves, Catalogue, Contact.
  Un bloc qui montre les données d'une fiche (preuves d'une solution, outils
  d'un éditeur…) demande laquelle.

### Modifié

- Une page existante qui affichait le contenu de l'éditeur WordPress s'affiche
  désormais en page flexible : son contenu se saisit dans un bloc Texte.

### Corrigé

- Une réponse laissée vide dans « Vos enjeux, nos réponses » (fiche industrie)
  n'affiche plus de carte blanche.

## 5.4.0

### Ajouté

- **Page Contact** (gabarit G8, `/contact/`) : un en-tête et le formulaire de
  contact. Ses textes se saisissent sur la page, dans *Pages → Contact*.
- **Page « Demande envoyée »** (`/contact/demande-envoyee/`, décision 16) :
  après chaque demande envoyée depuis un formulaire de contact du site, la
  personne y arrive : remerciement, retour à l'accueil, puis 3 études à lire.
  Elle n'est ni indexée ni dans le plan du site. Les inscriptions aux
  événements gardent leur message sur la page de l'événement.
- Les deux pages sont créées au déploiement et ne peuvent pas être mises à la
  corbeille.

## 5.3.0

### Ajouté

- **Liste des études de cas** (gabarit G3, `/etudes-de-cas/`) : 12 études par
  page, les chiffrées d'abord, filtres **Industrie**, **Logiciel** et **Enjeu**
  avec le nombre d'études, et une **recherche** par mots (sans tenir compte des
  accents). La liste se met à jour sur place à chaque choix ; l'adresse garde
  les filtres et peut se partager. Sans résultat : un message et 3 études
  proposées.
- Ses textes et libellés se saisissent dans *Études de cas → Textes de la
  liste* ; ils sont posés au déploiement.
- Le lien « Toutes les études », le lien « Études de cas » du fil d'Ariane et
  le plan du site mènent à cette liste dès qu'une étude est publiée.
- « Voir les N études Optimus » et « Voir les N études » d'une industrie mènent à
  la liste déjà filtrée sur ce logiciel ou cette industrie.

## 5.2.1

### Modifié

- **Étude de cas** : les listes *Solutions* et *Industrie* proposent aussi les
  fiches **en attente de relecture** (pas les brouillons). Une étude peut ainsi
  être préparée et publiée avant ses solutions ; une fiche en relecture
  n'apparaît sur la page de l'étude qu'une fois publiée.

## 5.2.0

### Ajouté

- **Page d'une étude de cas** (gabarit G6) : en-tête avec l'industrie et le
  téléchargement direct du PDF, informations clés (logiciel, industrie, source,
  document), puis des blocs à ordonner : *Problème, solution, résultat* · *Le
  regard d'Optelya* (texte et signature obligatoires) · *Détails techniques* ·
  *Étude complète (PDF)* · *À lire aussi* · *Contact*. Un bloc vide ne s'affiche
  pas. « Prévisualiser » montre désormais la page.
- Les cartes d'études du site mènent à leur page (« Lire l'étude »).
- Les études existantes reçoivent leurs blocs et leurs textes de départ au
  déploiement. **Une étude déjà publiée est visible dès cette version**, dans le
  plan du site aussi.

### Modifié

- **Administration** : « Secteur » devient « Industrie » dans les champs et
  leurs consignes, comme le menu.

## 5.1.0

### Ajouté

- **Fiche événement** : l'option *Masquer les informations clés* retire de la
  page le bandeau Date, Horaires, Lieu, Places, Inscriptions, avec l'éditeur et
  les étiquettes. Désactivée par défaut. Les cartes et l'agenda montrent
  toujours ces informations.

## 5.0.2

### Modifié

- **Plus aucune limite de caractères à la saisie**, sur aucun champ : promesse,
  phrase de carte et bénéfices d'une solution, accroche, introduction et enjeux
  d'une industrie, textes d'un événement, introductions des listes, descriptions
  pour les moteurs de recherche. Pour ces dernières, 160 caractères restent
  conseillés : au-delà, Google coupe le texte.

## 5.0.1

### Modifié

- **Champs « Titre »** : plus aucune limite de caractères à la saisie (bénéfices
  d'une solution, enjeux d'une industrie, blocs et vidéos d'un événement, titres
  pour les moteurs de recherche). Pour ces derniers, 50 à 60 caractères restent
  conseillés : au-delà, Google coupe le titre.

## 5.0.0

Version majeure : la contribution change d'écran. Tout ce qu'une page affiche
se saisit sur cette page (règle du 14/12/2026). Seuls les e-mails des inscrits
et la page d'annulation restent communs. Le site s'affiche à l'identique après
le déploiement : la migration recopie les textes existants.

### Modifié

- **Fiches solution, éditeur et industrie** : les titres de section sont dans
  leur bloc, les liens de l'en-tête en haut de la fiche. *Solutions →
  Réglages* et *Industries → Réglages* sont supprimés.
- **Bloc contact** : titre, introduction, étapes et mention se saisissent sur
  chaque fiche (solution, éditeur, industrie, événement) et sur chaque liste,
  pré-remplis. Avant, seul le titre était propre à la page.
- **Listes** (solutions, industries, agenda et tous les événements) : leurs
  textes passent dans une page de *Pages*, ouverte par **Textes de la liste**
  dans le menu du type, avec son propre « Référencement et partage ». Ces pages
  appartiennent à l'administrateur : l'éditeur et l'administrateur les
  modifient, plus le contributeur.
- **« Ce qu'Optelya ajoute »** : une solution ne reprend plus les panneaux de
  son éditeur ; chaque solution qui n'en avait pas a reçu leur copie.
- *Événements → Réglages* ne garde que les e-mails et la page d'annulation.

### Ajouté

- **Libellés** : les mots des boutons, liens et faits clés (« Lire l'étude »,
  « Voir les {n} solutions {éditeur} », « {n} places restantes », « Date »,
  « Lieu »…) se modifient sur la fiche ou la liste qui les montre, accordéon
  « Libellés ». Un libellé vidé reprend celui de départ.
- Une nouvelle fiche arrive avec ses titres, son bloc contact et ses libellés
  de départ.

## 4.4.0

### Modifié

- **Fiche solution → « Ce que le logiciel résout »** : les bénéfices sont
  facultatifs et sans nombre imposé (3 par ligne à l'écran) ; sans bénéfice, le
  bloc ne s'affiche pas. Titre jusqu'à 80 caractères (40 avant), texte jusqu'à
  400 (140 avant).
- **Fiche industrie** : les « autres études du secteur » se choisissent sur la
  fiche (bloc « Études et vidéo », champ *Autres études du secteur*), dans
  l'ordre voulu. Laissé vide, le bloc garde le choix automatique.
- **Études de cas** : le champ « Logiciels » s'appelle « Solutions ».
- **Événements** : la pastille de l'éditeur, sur la fiche et sur les cartes,
  mène à la fiche de l'éditeur.
- **Événements** : le lien d'inscription chez l'organisateur s'ouvre dans un
  nouvel onglet et le signale (flèche ↗, « nouvel onglet » lu par les lecteurs
  d'écran) ; les liens vers les pages du site s'ouvrent dans la même page.

## 4.3.0

### Ajouté

- **Contact → Données personnelles** : une ligne par demande de contact et par
  inscription (formulaire, nom et prénom, e-mail, page du formulaire et son
  adresse, date de réception, date d'effacement), avec recherche et bouton
  « Effacer » pour répondre à une demande d'effacement. Éditeur et
  administrateur.
- Une demande de contact est désormais gardée **trois mois** (nom, e-mail,
  page ; jamais le message, qui reste dans l'e-mail), puis effacée
  automatiquement. *Outils → Exporter / Effacer les données personnelles* la
  trouvent par e-mail.

## 4.2.0

### Ajouté

- **Accueil, section « Références (logos) »** : les logos des clients ou
  éditeurs, saisis dans la section (image et nom), non cliquables. Défilement
  automatique en boucle, activable dans l'admin, arrêté au survol, au clavier
  et par un bouton pause ; le visiteur fait toujours défiler les logos lui-même
  (flèches, glisser à la souris, doigt, clavier). Aucun mouvement pour qui a
  demandé moins d'animations.

## 4.1.0

### Modifié

- **Inscription sur le site** : l'adresse qui reçoit les inscriptions se
  saisit sur chaque événement, pré-remplie avec l'adresse des demandes de
  contact. Chaque changement est signalé par e-mail à cette adresse et affiché
  sous le champ (qui, quand, adresse d'avant).

### Retiré

- La liste « Destinataires des inscriptions aux événements » de *Contact →
  Configuration*. Une adresse choisie puis sortie de la liste, jusqu'ici
  ignorée, est effacée.

## 4.0.0

Version majeure : la saisie change. Un texte n'est plus commun à plusieurs
fiches, chaque page se saisit sur elle-même.

### Modifié

- **Fiche événement** : ses titres et messages (programme, inscription,
  étapes, case « être recontacté », mention RGPD, demande reçue, complet,
  inscriptions closes, inscription chez l'organisateur, événement terminé,
  autres événements, titre du bloc contact) se saisissent sur chaque
  événement, dans « Textes de la page » en bas de la fiche. Une nouvelle fiche
  arrive pré-remplie ; chaque fiche existante a reçu les textes des réglages.
- **Événements → Réglages** : les onglets « Fiche événement » et « Inscription
  sur le site » disparaissent. Restent l'agenda, tous les événements, les
  e-mails et la page d'annulation.

## 3.7.0

### Ajouté

- **Envoyer un e-mail de test** (*Événements → Réglages*, onglet « E-mails ») :
  chacun des quatre e-mails des inscrits, à l'adresse de son choix, tel qu'il
  est enregistré (pied compris, objet précédé de « [Test] »). Les repères sont
  remplis avec le dernier événement créé. Réservé à l'éditeur et à
  l'administrateur.

### Modifié

- **Événements → Réglages** : une phrase sous chaque onglet dit à quoi il sert
  et où ses textes s'affichent.

## 3.6.2

### Modifié

- **« Ce qu'Optelya ajoute »** (fiches éditeur et solution) : le lecteur d'un
  panneau et le titre d'un apport ne sont plus obligatoires. Seul ce qui est
  rempli s'affiche, sur les fiches comme sur l'accueil : plus de titre ni de
  ligne vides quand un champ est laissé blanc.

### Sécurité

- `composer/installers` 2.4.0 (au moins) : la 2.3.0 laissait un paquet écrire
  hors de son dossier à l'installation (alerte GHSA-cq4x-wmwc-7frq, publiée le
  14/12/2026).

## 3.6.1

### Corrigé

- **Pages 500 et maintenance sans mise en forme en production** : écrites au
  déploiement, elles appelaient leur feuille de style en `http://`, bloquée par
  le navigateur. Elles sont réécrites en `https://` au prochain déploiement.
- **Page introuvable** : sans aucune liste en ligne, elle n'annonce plus des
  pages qu'elle n'affiche pas.
- **Page 500** : lien « Aller au contenu » pour le clavier, comme sur les autres
  pages.
- Une copie des pages 500 et maintenance qui n'a pas pu s'écrire est retentée,
  et deux visites simultanées ne mélangent plus leurs copies.
- **Sitemap** : plus de sous-sitemap vide quand aucune liste n'est en ligne.
- **Polices** : la police à chasse fixe n'est plus téléchargée deux fois.
- **Vidéo de l'accueil** : décorative, elle est ignorée par les lecteurs
  d'écran.

### Sécurité

- L'identifiant de connexion de l'auteur n'apparaît plus dans les aperçus de
  page (`/wp-json/oembed/…`).
- Ne sont plus servis : la liste des dépendances et de leurs versions
  (`vendor/`), les `readme` des plugins, la structure des champs (`acf-json/`),
  `readme.html`, `license.txt` et `install.php` du cœur, les drop-ins appelés
  directement, et tout PHP placé dans les médias.
- Les copies des pages 500 et maintenance portent l'en-tête `X-Robots-Tag:
  noindex`.

### À faire sur chaque serveur

- Reporter dans `shared/.htaccess` les nouvelles règles du `.htaccess` du dépôt
  (bloc des dépendances et en-tête `X-Robots-Tag`) — voir
  [`readme/securite.md`](readme/securite.md).

## 3.6.0

### Ajouté

- **Page introuvable (404)** aux couleurs du site : titre, texte et deux
  boutons saisis dans *Réglages → Configuration*, onglet « Pages d'erreur ».
  Dessous, une carte par liste en ligne (solutions, industries, événements…) :
  une liste vide ou pas encore construite n'est jamais proposée.
- **Page d'erreur du site (500)** : même en-tête que la 404, textes dans le
  même onglet. Elle s'affiche aussi quand la base de données ne répond plus.
- **Page de maintenance** : sans menu ni lien, titre et texte dans le même
  onglet. Avant une intervention prévue, y écrire l'heure de retour.
- Ces deux pages restent visibles quand WordPress est en panne : le site en
  garde une copie fixe, refaite à chaque enregistrement de la configuration et
  à chaque nouvelle version.

### À faire sur chaque serveur

- Reporter dans `shared/.htaccess` les deux lignes `ErrorDocument` ajoutées au
  `.htaccess` du dépôt (page 500 quand PHP lui-même ne répond plus) — voir
  [`readme/deploiement.md`](readme/deploiement.md).

## 3.5.0

### Ajouté

- **E-mail « place confirmée »** à la personne, dès qu'Optelya confirme sa place
  dans *Événements → Inscriptions*.
- **Rappel deux jours avant l'événement**, aux places confirmées, une fois.
- **Lien personnel dans chaque e-mail** : la personne annule sa place (rendue
  aux autres, e-mail « inscription annulée », Optelya prévenu) ou ne reçoit
  plus aucun e-mail sur les événements, sans compte ni mot de passe.
- **Lien de connexion ou adresse précise** par événement : jamais affiché sur
  la page, envoyé aux inscrits confirmés.
- **Textes contribuables** des quatre e-mails, de leur pied et de la page
  d'annulation, dans *Événements → Réglages*.

### Modifié

- La fiche annonce la troisième étape, « un rappel vous est envoyé deux jours
  avant » ; la mention sur les données cite le rappel ; l'e-mail « demande
  reçue » porte le lien d'annulation. Remplacés seulement s'ils n'avaient pas
  été modifiés depuis la 3.4.0.

## 3.4.0

### Ajouté

- **Inscription aux événements sur le site** : nom, e-mail, société, fonction
  facultative, et une case facultative pour accepter d'être recontacté par
  Optelya. La personne reçoit un e-mail « demande reçue », Optelya un e-mail
  avec l'inscription ; une page sans rechargement en double, et le message
  « demande reçue » à la place du formulaire.
- **Nombre de places** par événement (facultatif) : « 18 places restantes » sur
  la carte et la fiche, puis « Complet » et le formulaire disparaît. Une place
  est prise dès la demande ; une inscription à la corbeille la rend.
- **Les inscrits dans l'admin**, *Événements → Inscriptions* (administrateur et
  éditeur seulement) : filtre par événement, « Confirmer la place », corbeille ;
  le nombre d'inscrits dans la liste des événements.
- **Destinataire par événement**, choisi dans une liste tenue dans *Contact →
  Configuration* ; sans choix, le destinataire des demandes de contact.
- **Textes de l'inscription contribuables** dans *Événements → Réglages* :
  étapes, case, mention sur les données, message et e-mail « demande reçue »,
  événement complet.
- **Données des inscrits effacées trois mois après l'événement**, chaque jour,
  automatiquement ; export et effacement par adresse dans les outils RGPD de
  WordPress.

### Modifié

- Sur une fiche événement aux inscriptions closes, le formulaire est une
  demande de contact ordinaire (l'objet de l'e-mail ne dit plus
  « Inscription »).

## 3.3.0

### Modifié

- **Les panneaux « Ce qu'Optelya ajoute » se saisissent sur chaque fiche
  Éditeur**, dans son bloc, et non plus une fois pour toutes dans *Solutions →
  Réglages*. Une fiche solution peut avoir les siens ; vide, elle montre ceux de
  son éditeur. Le titre par défaut reste dans les réglages.
- Au déploiement, les panneaux communs actuels sont recopiés sur chaque fiche
  éditeur, et sur les solutions sans éditeur : aucune page ne change le jour de
  la mise en ligne (vérifié sur la copie de la production, 26 fiches sur 26
  identiques).

## 3.2.0

### Ajouté

- **Les événements** : webinaires, journées techniques et formations, saisis
  dans le nouveau menu *Événements*. Une ligne par journée (date, horaires,
  programme du jour) suffit : dates, horaires et état de l'événement se
  calculent seuls, en heure de Paris.
- **L'agenda** (`/evenements/`) : les événements à venir sur une frise qui
  défile, du plus proche au plus lointain, puis les quatre derniers passés. Sans
  événement à venir, un message propose de parler à un expert.
- **La fiche d'un événement** : informations clés, programme jour par jour
  quand il dure plusieurs jours, blocs au choix (texte, image et texte, vidéos,
  carrousel d'images, chacun autant de fois que voulu), puis l'inscription : le
  formulaire du site, ou un bouton vers le site de l'organisateur. Une fois la
  date limite ou le début passés, la fiche propose de parler à un expert.
- **Tous les événements** (`/evenements/tous/`), année par année.
- **Étiquettes d'événement** (« Gratuit », « En anglais »…), une liste tenue
  dans *Événements → Étiquettes*.
- Les textes communs (titres, messages) se saisissent dans *Événements →
  Réglages*, pré-remplis avec ceux des maquettes.
- **Chaque demande reçue par e-mail dit de quelle page elle vient** ; envoyée
  depuis un événement, son objet commence par « Inscription » et nomme
  l'événement.
- Une journée qui finirait avant de commencer est refusée à l'enregistrement.

### Corrigé

- Dans le titre d'un bloc contact, un « ? » ou un « : » ne commence plus
  jamais une ligne.

## 3.1.0

### Ajouté

- **Le titre du bloc « Ce qu'Optelya ajoute » se saisit fiche par fiche**,
  sur les fiches solution et éditeur, dans le bloc lui-même. Vide, la fiche
  garde le titre commun de *Solutions → Réglages*, où « {nom} » est désormais
  remplacé par le nom de la fiche.

### Corrigé

- **La page d'une étude de cas répond « page introuvable »** tant que son
  gabarit n'existe pas : elle affichait une page presque vide, avec son seul
  titre. Il en va de même pour tout type de contenu sans gabarit.

## 3.0.1

### Modifié

- **Mise à jour de la pile** : WordPress 7.2.0, WP Super Cache 3.1.7, PHP
  8.5.13 (image Docker locale), Node 26.15, toutes les dépendances PHP et
  JavaScript à leur dernière version compatible, aucune vulnérabilité connue
  (`composer audit`, `npm audit`).
- Aucun changement visible : styles et scripts compilés identiques, octet par
  octet, à la version précédente ; seule la police IBM Plex Mono est livrée
  dans sa nouvelle version.
- **Le déploiement met à jour la base de données de WordPress** quand une
  nouvelle version du cœur l'exige : plus de message « Mise à jour de la base
  de données nécessaire » à l'ouverture de l'admin. En cas d'échec, le
  déploiement passe en rouge et indique la commande à lancer.

## 3.0.0

### Modifié

- **Les fiches solution, éditeur et industrie se construisent par blocs**,
  comme la page d'accueil : plus d'onglets. En haut, les champs fixes de
  l'en-tête et de la carte ; en dessous, « Blocs de la page », qu'on glisse
  pour changer leur ordre, qu'on retire ou qu'on rajoute. Chaque type a ses
  propres blocs. Le fond alterne seul selon la position.
- **Le contenu déjà saisi passe dans les blocs au déploiement**, dans l'ordre
  d'aujourd'hui : les pages publiques ne changent pas.
- Une nouvelle fiche s'ouvre avec tous ses blocs.
- Sans bloc Contact sur une fiche, « Parler à un expert » mène au formulaire de
  l'accueil.
- Sur une fiche industrie, la vidéo se saisit dans le bloc « Études et
  vidéo », où elle s'affiche déjà.

### Ajouté

- **Boîte « Référencement et partage »** dans la colonne de droite de chaque
  fiche et de chaque page (sauf l'accueil) : titre, description et image pour
  Google et pour l'aperçu d'un lien partagé sur LinkedIn ou Teams.
  Facultative : vide, la page garde son titre, sa description et son image
  automatiques.

## 2.3.1

### Corrigé

- **Une liste sans contenu publié répond 404** au lieu d'une page vide indexée
  (`/solutions/` et `/industries/` avec tout le catalogue en relecture) ; elle
  sort du plan du site et n'est plus liée, puis revient seule à la première
  publication. `/etudes-de-cas/`, pas encore construite, répond 404 aussi.
- Une fiche solution ne montre plus en pastille une industrie non publiée, ni
  « Industries concernées : » seul.


### Ajouté

- **Sous-menu « Solutions »** dans l'en-tête : les éditeurs et leurs
  solutions, en colonnes sur ordinateur, dépliés dans le menu sur mobile, avec
  un lien vers toutes les solutions. Rempli tout seul depuis les contenus
  publiés ; il apparaît sur le lien de menu où la case « Sous-menu des
  solutions » est cochée (*Apparence → Menus*).

### Modifié

- Un « ▾ » tapé à la fin d'un titre de menu n'est plus affiché.


### Corrigé

- **Le déploiement joue de nouveau l'amorçage et la purge des caches** : il ne
  trouvait plus WP-CLI sur le serveur depuis au moins la 2.0.0 (phrases de
  carte, textes des listes et titres des fiches absents en ligne, posés à la
  main le 21/11). S'il ne le trouve pas, le déploiement échoue désormais au
  lieu d'afficher un simple avertissement.


### Ajouté

- **Les titres de la fiche solution se saisissent dans l'admin**
  (*Solutions → Réglages*, onglet « Fiche solution ») : lien vers les preuves,
  « Ce que {nom} résout », « Découvrir les autres solutions {éditeur} »,
  « Détails techniques », libellé des industries, lien vers la fiche produit,
  titre du bloc contact par défaut. Les textes affichés jusqu'ici sont posés au
  déploiement : la page ne change pas.

### Modifié

- « {nom} en situation » et « {nom} en démonstration » sont **communs** aux
  fiches solution et éditeur : ils passent de l'onglet « Fiche éditeur » à
  l'onglet « Fiches solution et éditeur », avec ce qui y était saisi.


Aucun changement visible : le HTML des 9 pages du catalogue est identique à
celui de la 2.1.0 (comparé page par page).

### Modifié

- Code relu : les réglages du catalogue, les ancres des sections et les règles
  répétées (lien « Voir … », preuve d'une carte, une rangée de cartes) n'existent
  plus qu'une fois. Les pages indexées et la présence du bloc contact se
  déduisent des gabarits livrés : livrer une nouvelle page suffit, rien à
  déclarer.

## 2.1.0

### Ajouté

- **Liste des solutions** (`/solutions/`) : toutes les solutions en cartes
  (éditeur, phrase, preuve chiffrée), filtrées par enjeu — un bloc à la fois,
  choix gardé dans l'adresse (`?enjeu=tolerances`) — puis les trois éditeurs.
- **Liste des industries** (`/industries/`) : une carte par secteur.
- **Fiche industrie** : le nom du secteur en titre et son accroche dessous, ses
  enjeux et les logiciels qui y répondent, ses chiffres, ses autres études ;
  sans étude publiée, des cas proches.
- **Fiche éditeur** : le tableau de ses outils, ses chiffres, sa démonstration,
  ce qu'Optelya ajoute.
- **Tout se saisit dans l'admin** : nouveaux réglages *Solutions → Réglages*
  (liste des solutions, fiche éditeur) et *Industries → Réglages* ; nouveaux
  champs sur les industries, les éditeurs et les enjeux (ordre, description).
  Un même élément (en-tête, titre de section, bandeau, visuel, vidéo) se saisit
  partout de la même manière. Les textes des maquettes sont posés au
  déploiement, seulement dans les champs vides.
- Les nouvelles pages sont indexées, dans le plan du site, avec leur
  description, leur fil d'Ariane et leurs données structurées.
  Titre d'une liste : son titre principal ; d'un éditeur : son nom et ses
  logiciels (« Sigmetrix : CETOL 6σ, EZtol… »).

### Modifié

- Le fil d'Ariane et les pastilles d'industries d'une fiche solution mènent
  désormais aux pages construites (liste, éditeur, industrie).
- Une carte d'étude ne mène plus à la page de l'étude tant qu'elle n'est pas
  construite (elle affichait une page vide).
- Le catalogue est lu une fois puis gardé en cache : les pages qui affichent
  des cartes font moins de requêtes.
- « Parlons-en » ne se coupe plus en fin de ligne dans les titres du bloc
  contact.

## 2.0.1

### Sécurité

- **WordPress 7.1.5** : corrige la faille signalée sur les versions
  antérieures. Le site refuse désormais toute version plus ancienne.
- Outils de développement et de compilation mis à jour (versions correctives,
  sans effet sur le site).

## 2.0.0

Version majeure : la saisie d'une fiche solution change (un onglet disparaît,
un champ obligatoire arrive).

### Modifié

- **« Découvrir les autres solutions de l'éditeur »** remplace l'aide au choix
  sur la fiche solution : les autres solutions du même éditeur s'affichent
  toutes seules, en cartes (3 au plus, puis un lien vers la page de l'éditeur
  quand elle existera). Rien n'est plus à saisir pour ce bloc.
- **Nouveau champ « Phrase de carte »** sur chaque solution (une phrase, 90
  caractères) : c'est le texte de sa carte. Les 8 solutions existantes le
  reçoivent automatiquement au déploiement ; une phrase déjà saisie n'est
  jamais remplacée.

### Retiré

- L'onglet **« Aide au choix »** de la fiche solution (titre, introduction et
  lignes) : son contenu n'est plus affiché.

## 1.1.2

### Modifié

- **Liste « quel outil pour quel besoin » revue** : un tableau sur toute la
  largeur, avec le nom de la solution, son usage, puis le lien « Voir … » au
  bout de la ligne ; chaque ligne est cliquable en entier. L'éditeur n'y est
  plus rappelé quand toutes les solutions sont du même éditeur.
- **Pas de lien « tout voir » qui répète la seule carte** : il n'apparaît que
  s'il reste des études à voir au-delà des cartes affichées.

## 1.1.1

### Corrigé

- **Plus de lien vers une page pas encore construite** : dans le fil d'Ariane
  d'une fiche solution, « Solutions » et le nom de l'éditeur s'affichent sans
  lien tant que leur page n'existe pas, et le lien « Voir les études » n'apparaît
  qu'avec la bibliothèque. Ils menaient à une liste brute ou à une page vide.
  Sur mobile, le fil d'Ariane remonte à la dernière étape qui a une page.
- **Cartes alignées** : sur une même ligne de cartes, le trait de séparation et
  le lien « Lire l'étude » sont à la même hauteur partout.
- Dans la liste « quel outil pour quel besoin », le lien « Voir … » se place
  sous la description, comme dans une carte.

## 1.1.0

### Modifié

- **Toutes les cartes du site se présentent de la même manière** : même cadre,
  titre de même taille, et un lien toujours orange, souligné et suivi d'une
  flèche.
- **L'éditeur est affiché en tête de chaque carte** qui cite un logiciel
  (Noesis Solutions, Sigmetrix, FunctionBay), ainsi que dans la liste « quel
  outil pour quel besoin ».
- **Un seul bouton principal, orange** : « Envoyer ma demande » prend la même
  couleur que « Parler à un expert ».
- Le formulaire de contact et les panneaux prennent le même cadre que les
  cartes.

## 1.0.1

### Modifié

- **En-tête aligné sur une référence du secteur** : le nom du site passe de
  26 à 30 px. Les liens du menu passent en majuscules grasses de 16 px,
  légèrement espacées, avec plus d'air entre eux sur grand écran. Le menu
  reste sur une ligne dès 960 px de large et la hauteur de l'en-tête ne change
  pas. Le bouton « Parler à un expert » garde son style.

## 1.0.0

Mise en ligne de **https://optelya.fr**.

### Ajouté

- **Une seule adresse pour le site** : `http://optelya.fr` et
  `www.optelya.fr` redirigent définitivement (301) vers `https://optelya.fr`,
  la même page, en une seule étape.
- Le navigateur reste ensuite en https sur le site (HSTS, un an).

## 0.26.1

### Modifié

- **En-tête plus lisible** : le nom du site passe de 22 à 26 px et les liens
  du menu de 15 à 17 px sur ordinateur. Sur mobile, le nom gagne 2 px et le
  menu déplié passe à 18 px. La hauteur de l'en-tête ne change pas.

## 0.26.0

### Ajouté

- **Menu « Contact »** dans l'administration, avec deux entrées :
  - **Tableau de bord** : le nombre de demandes par mois et l'adresse qui les
    reçoit (auparavant *Outils → Contact*, réservé aux administrateurs) ;
  - **Configuration** : l'adresse qui reçoit les demandes du formulaire,
    distincte de l'expéditeur des e-mails du site (*Réglages → Email*).

### Modifié

- **Le destinataire des demandes quitte *Réglages → Configuration*** pour
  *Contact → Configuration*. L'adresse déjà saisie est conservée.
- Le menu *Contact* est ouvert aux administrateurs et aux éditeurs, **plus aux
  contributeurs** : ils ne peuvent plus choisir qui reçoit les demandes.

## 0.25.1

### Corrigé

- Message après l'envoi du formulaire de contact : « Merci, votre demande a
  bien été envoyée. Un expert vous répondra rapidement. »

## 0.25.0

### Ajouté

- **Partage sur les réseaux** : l'image d'aperçu (LinkedIn, Teams,
  messageries) est recadrée d'office au bon format, 1200 × 630 px. Une fiche
  solution montre son propre visuel, s'il en a un.
- **Profils de l'entreprise** dans *Réglages → Configuration* (LinkedIn,
  YouTube…) : ils disent aux moteurs de recherche et aux assistants IA qui est
  Optelya. Rien ne s'affiche sur le site.
- **Données structurées sur chaque page** : l'entreprise (description, zone
  servie, profils), et sur une fiche solution le fil d'Ariane et le produit
  avec son éditeur.

### Modifié

- Les pages dont le gabarit n'existe pas encore (études, éditeurs,
  industries, listes) sont exclues des moteurs de recherche jusqu'à leur
  livraison.
- Chaque page a sa propre description pour les moteurs, ou aucune : celle de
  l'accueil n'est plus répétée partout.

### Corrigé

- `/page/2/` (et suivantes) ne duplique plus l'accueil : redirection vers
  l'accueil.

## 0.24.0

### Modifié

- **La production ne se déploie plus qu'avec un tag.** Une poussée sur `main`
  ne part plus en ligne : pour livrer, poser sur `main` un tag égal à la
  version (`git tag -a 0.24.0 -m "…" && git push origin 0.24.0`).

## 0.23.1

### Corrigé

- Un seul bouton de cache dans la barre d'outils, « Vider le cache », qui vide
  les pages et les données : celui de WP Super Cache, qui ne vidait que les
  pages, disparaît (module `rapkalin-cache` 1.1.0).

## 0.23.0

### Ajouté

- **Liens « bientôt disponibles »** : dans *Apparence → Menus*, un lien vers une
  section pas encore construite se coche « Section bientôt disponible ». Le
  menu affiche alors « Bientôt » à côté de lui, et un clic ouvre un court
  message avec un bouton vers le formulaire de contact. Titre et texte du
  message dans *Réglages → Configuration*.

## 0.22.0

### Modifié

- **Les modules maison deviennent des paquets Composer** (`rapkalin/rapkalin-cache`,
  `rapkalin/rapkalin-mail`, `rapkalin/rapkalin-security`), chacun dans son
  dépôt GitHub privé, versionné et testé par sa propre CI. Ils partent avec la
  release : plus rien à déposer à la main dans `shared/mu-plugins/`.

### À faire

- Créer le jeton GitHub en lecture seule des trois dépôts, et l'enregistrer en
  secret de dépôt `COMPOSER_AUTH` (et dans `auth.json` en local).
- Après le premier déploiement de cette version : supprimer
  `shared/mu-plugins/` sur chaque serveur.

## 0.21.0

### Ajouté

- **Cache de page** (WP Super Cache) : les visiteurs anonymes reçoivent une
  page déjà fabriquée, l'accueil répond en 40 ms au lieu de 459 ms (mesuré en
  local). Allumé par `PAGE_CACHE` dans le `.env` de chaque serveur, éteint en
  local. Une page a au plus 12 h : le formulaire de contact reste valable.
- **Le cache se vide tout seul** quand un contenu, un menu ou *Réglages →
  Configuration* change, et à chaque déploiement ; bouton **Vider le cache**
  dans la barre d'outils pour les éditeurs et les administrateurs.
- Module maison `rapkalin-cache`, partagé entre les sites (hors dépôt, dans
  `shared/mu-plugins/`) : cache de page et cache applicatif tenus ensemble,
  commande `wp rapkalin-cache`. Le cache applicatif est prêt ; ses premières
  clés arriveront avec les archives.

### À faire sur chaque serveur

- Déposer `rapkalin-cache` dans `shared/mu-plugins/`.
- Ajouter `PAGE_CACHE='true'` à `shared/.env`.

## 0.20.0

### Ajouté

- **Fiche solution** (`/solutions/optimus/`…), d'après la maquette validée :
  fil d'Ariane discret en tête de page (chevrons, lien parent seul sur
  mobile), promesse et visuel, bénéfices, vidéo de démonstration chargée
  au clic (sous-titres, transcription), études chiffrées **ou** applications
  et industries, aide au choix entre logiciels voisins, apports d'Optelya,
  détails techniques dépliables avec fiche PDF, bloc contact.
- **Catalogue contribuable** : types de contenu *Solutions*, *Éditeurs*,
  *Industries*, *Études de cas* et classement *Enjeux*, reliés entre eux ;
  *Solutions → Réglages des solutions* pour les textes communs à toutes les
  fiches.
- **Contenu initial du catalogue** posé une fois par environnement : 3
  éditeurs, 8 solutions, 5 industries, 39 études, dont les 7 chiffres
  vérifiés.
- Titre « Produit – Éditeur – Optelya » et promesse comme description pour les
  moteurs ; les fiches solution entrent dans le plan du site.

### Modifié

- **L'en-tête prend le bleu très clair du fond du site** (#E8F0FF, au lieu de
  #BBE1FF) ; un trait fin le sépare du contenu. La couleur reste modifiable
  dans *Réglages → Configuration*.
- Le bouton « Parler à un expert » de l'en-tête descend au bloc contact de la
  page quand elle en a un, sinon mène à celui de l'accueil.
- Les blocs de l'accueil (hero, cartes, résultats, panneaux, contact) sont
  devenus des composants partagés avec la fiche solution — rendu de l'accueil
  inchangé.

### Corrigé

- Un titre contenant un mot très long ne fait plus déborder la page sur un
  écran de 320 px : le mot passe à la ligne.

## 0.19.0

### Ajouté

- **Connexion protégée** (module `rapkalin-security` 1.2.0, à déposer dans
  `shared/mu-plugins/`) :
  - blocage de 15 minutes après 5 tentatives échouées depuis une même adresse,
    ou 10 sur un même identifiant ; inscrit dans *Comptes → Connexions* ;
  - `/login`, `/admin`, `/dashboard`, `/wp-login.php` ne mènent plus à la page
    de connexion (page introuvable) ;
  - adresse de connexion personnalisée, réglée par `LOGIN_SLUG` dans le
    `.env` : l'adresse habituelle et l'administration répondent alors « page
    introuvable » aux visiteurs non connectés. **Noter l'adresse choisie.**

## 0.18.0

### Modifié

- **Le destinataire des demandes de contact se règle dans l'admin** : champ
  « Destinataire des demandes de contact » de *Réglages → Configuration*,
  modifiable par tous les rôles. Vide : l'e-mail d'administration. La variable
  `CONTACT_RECIPIENT` du `.env` n'est plus lue (la retirer des serveurs si elle
  y a été ajoutée) ; **renseigner le champ après le déploiement**.

## 0.17.0

### Modifié

- **Mise à jour de la pile** : WordPress 7.1.4, PHP 8.5.12 (image Docker
  locale ; l'hébergement doit suivre la dernière 8.5), Node 26.13 (LTS), toutes
  les dépendances PHP et JavaScript à leur dernière version, aucune
  vulnérabilité connue (`composer audit`, `npm audit`).
- **Intégration et déploiement** : actions GitHub à leur dernière version
  majeure (Node 24). L'archive transmise du build au déploiement est
  désormais vérifiée par son empreinte.
- Aucun changement visible : styles et scripts compilés identiques, octet par
  octet, à la version précédente.

## 0.16.1

### Corrigé

- Le bouton « Parler à un expert » du menu mobile était rétréci par une règle
  destinée au bouton de la barre.
- *Outils → Journal* : la purge refuse une liste inconnue au lieu de vider les
  erreurs, et la limite de conservation affichée est celle des erreurs.
- La recherche affiche « Résultats pour « … » » et un message quand rien ne
  correspond.

### Modifié

- Relecture du code (revue du 05/11/2026) : code mort retiré, styles et blocs
  dupliqués regroupés (mixins, variables, fonctions communes), section
  « Ce qu'Optelya vous apporte » passée au composant de titre, bouton du
  formulaire passé au composant bouton. Rendu vérifié identique, élément par
  élément, avant et après.

## 0.16.0

### Ajouté

- **Référencement** : titre de la page d'accueil réglable (« Titre pour les
  moteurs de recherche » dans *Configuration*, par défaut « Logiciels de
  simulation et d'optimisation – Optelya ») et **image de partage** pour les
  aperçus LinkedIn, Teams et messageries. Le site décrit aussi l'entreprise
  aux moteurs (données structurées).

### Modifié

- **Référencement** : le plan du site ne liste plus que les pages ; archives,
  flux RSS et pages de médias répondent « page introuvable » (le site n'a pas
  de blog) ; la page affichée après l'envoi du formulaire n'est plus indexable.
- **Plus léger** : les polices ne chargent plus les alphabets grec, cyrillique
  et vietnamien (−20 Ko pour deux symboles). Le script est compressé. ⚠️ Sur
  chaque serveur, reporter le changement de `.htaccess` — voir
  `readme/performance.md`.
- **Accessibilité** : titres du pied de page balisés comme titres ; contour de
  focus identique dans tous les navigateurs ; le formulaire indique que les
  champs sont obligatoires sauf mention contraire.

### Corrigé

- Le bouton « Parler à un expert » du menu mobile était écrasé (22 px de haut
  au lieu de 44).

## 0.15.0

### Modifié

- **Fond des pages en bleu très clair** (#E8F0FF), et sections alternées
  (« Vous hésitez ? », « Ce qu'Optelya vous apporte ») dans un bleu un ton plus
  soutenu (#D6E4FB) au lieu du gris-vert. Les textes orange restent lisibles
  (4,52:1 pour 4,5:1 requis) : un fond plus foncé les ferait passer sous le
  seuil.

## 0.14.1

### Modifié

- **Déploiement** : l'archive intermédiaire du site, produite par le build et
  reprise par le déploiement, est supprimée de GitHub au bout d'un jour au
  lieu de cinq. Build et déploiement restent deux étapes séparées, pour que le
  code tiers installé pendant le build n'ait jamais accès à la clé du serveur.
  Pour relancer un déploiement plus d'un jour après, relancer tout le workflow.

## 0.14.0

### Modifié

- **Logo de l'en-tête plus grand : 55 px de haut** (32 auparavant), sur tous
  les écrans. Fournir un logo de 110 px de haut pour les écrans haute densité ;
  55 px au minimum. L'en-tête passe de 73 à 84 px de haut avec un logo.
- **Sur mobile (moins de 600 px)**, le bouton « Parler à un expert » passe en
  tête du menu pour laisser la place au logo. Le même bouton reste visible
  juste dessous, dans le premier écran de l'accueil.

## 0.13.0

### Ajouté

- **Couleur de fond de l'en-tête réglable** dans *Réglages → Configuration*
  (bleu clair par défaut). Le texte de l'en-tête passe automatiquement en foncé
  ou en blanc pour rester lisible ; une teinte trop moyenne, illisible avec l'un
  comme avec l'autre, est refusée avec une explication.

## 0.12.0

### Modifié

- **C'est l'en-tête qui passe en bleu clair** (#BBE1FF, la teinte demandée), avec
  un texte foncé. Le fond des pages et des sections revient au blanc cassé et au
  gris-vert d'origine : la 0.9.0 avait coloré le mauvais fond. Un logo déposé
  dans *Configuration* doit désormais être en version foncée.
- **Journaux d'administration en trois écrans**, réservés aux administrateurs :
  *Comptes → Connexions* (réussies et échouées), *Outils → Activité*
  (contenus, comptes, réglages) et *Outils → Journal* (erreurs du site). Vider un
  écran n'efface que ce qu'il montre. Libellés en français. Nécessite le module
  `rapkalin-security` 1.1.0 dans `shared/mu-plugins/`.

## 0.11.0

### Ajouté

- **Description pour les moteurs de recherche** : nouveau champ dans *Réglages →
  Configuration* (160 caractères). Vide, l'accroche du site est utilisée.

### Modifié

- **Plus de saut de mise en page à l'ouverture sur mobile** : le menu est
  replié dès le premier affichage. Polices du premier écran chargées plus tôt.
- **Cache navigateur effectif** pour les styles, scripts et polices (30 jours).
  ⚠️ Sur chaque serveur, reporter le changement dans `shared/.htaccess` — voir
  `readme/performance.md`.
- **Accessibilité (audit RGAA)** :
  - bordure des champs du formulaire plus contrastée ;
  - liens « Lire l'étude » distincts pour les lecteurs d'écran ;
  - titres des cartes et des profils balisés comme titres ;
  - menus, pied de page et secteurs balisés comme listes ;
  - un message d'erreur par champ, qui dit quoi corriger ;
  - après un envoi du formulaire, le message de résultat reçoit le focus et le
    titre de la page annonce le résultat.
- Le bouton pause du visuel d'accueil n'apparaît plus tant qu'il n'y a pas de
  vidéo.
- La flèche « ▾ » disparaît des intitulés de menu du contenu initial. Sur un
  site déjà installé, la retirer dans *Apparence → Menus*.

## 0.10.0

### Ajouté

- **Logo dans l'en-tête** : nouveau champ « Logo de l'en-tête » dans *Réglages →
  Configuration*. Sans logo, le nom du site s'affiche comme avant.
- **Menu burger sous 960 px de large** (tablette et mobile) : logo, bouton
  « Parler à un expert » et menu sur une seule ligne, même sur un écran de
  320 px. Le menu se ferme avec Échap ou au choix d'un lien. Sans JavaScript, il
  reste déplié.

### Modifié

- **Affichage mobile** : espacements resserrés sous 600 px, titres de section
  qui s'adaptent à l'écran (toujours plus petits que le titre principal),
  champs du formulaire à la largeur de la carte, liens du pied de page et
  pastilles de secteur plus faciles à toucher.

## 0.9.0

### Modifié

- **Fond des pages en bleu très clair** (#E3F2FF) au lieu du blanc cassé, et
  sections alternées (« Vous hésitez ? », « Ce qu'Optelya vous apporte ») en
  bleu un ton plus soutenu (#CDE6FB) au lieu du gris-vert. Teinte plus claire
  que le #BBE1FF demandé : sur celui-ci, les textes orange n'étaient plus assez
  lisibles.

## 0.8.0

### Ajouté

- **Le formulaire de contact envoie les demandes** par e-mail, à l'adresse
  `CONTACT_RECIPIENT` du `.env` (à défaut, l'e-mail d'administration). Après
  l'envoi, un message confirme ; en cas d'erreur, la page revient avec ce qui a
  été saisi et les champs à corriger.
- **Protection contre les robots, sans service tiers ni cookie** : champ piège,
  délai minimal de remplissage, 5 envois par heure et par visiteur.
- **Outils → Contact**, réservé aux administrateurs : nombre de demandes
  envoyées et refusées, par mois et par motif. Aucune demande n'est conservée
  sur le site.

### Modifié

- **Plus aucun numéro de téléphone sur le site** : en-tête, section Contact et
  pied de page renvoient au formulaire. Les champs « Téléphone » disparaissent
  de *Configuration* et de la section Contact.

## 0.7.0

### Ajouté

- **Rôle « Éditeur Optelya »** : toutes les pages et tous les médias, quel qu'en
  soit l'auteur, plus les menus, le personnalisateur et *Réglages →
  Configuration*. C'est l'ancien périmètre du contributeur, élargi aux contenus
  des autres.

### Modifié

- **Le Contributeur Optelya ne gère plus que SES pages et SES médias**, comme
  l'« Auteur » de WordPress : il les crée, les publie, les modifie et les
  supprime. Il ne peut plus modifier les pages des autres — dont l'accueil — ni
  les menus ou le personnalisateur. Il garde *Réglages → Configuration*
  (slogan, bouton d'en-tête, coordonnées). Les comptes existants basculent au
  premier chargement de l'admin, quel que soit le compte connecté.
- *Comptes → Ajouter* propose Administrateur, Éditeur Optelya et Contributeur
  Optelya.

## 0.6.0

### Ajouté

- **Outils → Journal**, réservé aux administrateurs, en deux onglets :
  - **Activité** : connexions réussies et échouées, pages et médias créés,
    modifiés, mis à la corbeille, restaurés ou supprimés, comptes créés,
    supprimés ou changés de rôle, réglages enregistrés, menus, personnalisateur,
    extensions et thème. Filtrable par catégorie.
  - **Erreurs du site** : erreurs PHP (y compris fatales) et e-mails en échec,
    regroupées quand elles se répètent, avec leur nombre et la page concernée.
  - Conservation : 90 jours au plus, 200 entrées par liste ; aucune adresse IP.
    Chaque liste peut être vidée, et la purge reste inscrite au journal.

### Modifié

- **Les modules maison (`rapkalin-mail`, `rapkalin-security`) ne sont plus dans
  le dépôt** : ils se déposent dans `shared/mu-plugins/`, en local comme sur le
  serveur, et le déploiement les relie. Sans eux, le site tourne sans réglage
  d'e-mail ni journal.

## 0.5.0

### Ajouté

- **Réglages → Email**, réservé aux administrateurs : choix de l'envoi par le
  `sendmail` du serveur ou par un relais SMTP (hôte, port, chiffrement,
  identifiants), adresse et nom de l'expéditeur, et un bouton d'e-mail de test
  qui affiche l'erreur exacte en cas d'échec. Le mot de passe SMTP est chiffré
  en base et jamais réaffiché. Module `rapkalin-mail` repris de LCDS.
- **Mailpit** en local (<http://localhost:8042>) : les e-mails du poste de dev
  y sont capturés, aucun ne sort.

### Modifié

- Quand le `.env` renseigne `SMTP_HOST`, il prime sur la page, qui l'annonce.
  Sur un serveur, le laisser vide pour régler l'envoi depuis l'admin.

### Corrigé

- Outillage de tests : PHPUnit passe en 13.4.5 (Pest 5.3.4), qui corrige une
  faille publiée le 27/10/2026. `composer audit` aurait bloqué la CI, donc le
  déploiement. Sans effet sur le site.

## 0.4.0

### Ajouté

- **Rôle « Contributeur Optelya »**, repris de LCDS : pages, médias, menus,
  personnalisateur, *Réglages → Configuration* et son propre profil. Tout le
  reste est retiré du menu **et** refusé à l'accès (403) — articles, thèmes,
  extensions, comptes, outils, réglages du cœur, groupes de champs ACF.
- *Comptes → Ajouter* ne propose plus que **Administrateur** et **Contributeur
  Optelya**. Seul un administrateur crée un compte.
- « Mon compte » réduit aux champs utiles pour un contributeur ; tableau de bord
  réduit à « D'un coup d'œil ».

### Modifié

- *Réglages → Configuration* exige la capacité dédiée `optelya_manage_settings`
  (administrateur et contributeur) au lieu de `manage_options`.

Détail : [`readme/roles.md`](readme/roles.md).

## 0.3.1

### Corrigé

- **Les commandes WP-CLI du déploiement s'exécutent enfin.** Sur le serveur,
  `wp` est une enveloppe shell qui lance WP-CLI avec PHP 8.0 par défaut. Le
  déploiement l'appelait par `php8.5 wp`, ce qui recopiait le script au lieu de
  l'exécuter, sans erreur : activation d'ACF, contenu initial et purge du cache
  n'avaient jamais tourné. Le déploiement règle maintenant l'enveloppe sur
  PHP 8.5 (`uiwpcli_PHP_FLAVOR`) et vérifie que WP-CLI répond vraiment.
- Si WordPress n'est pas encore installé, le résumé du déploiement le dit, avec
  la marche à suivre.
- Les commandes WP-CLI de `readme/deploiement.md` étaient fausses sur ce
  serveur pour la même raison.

## 0.3.0

La marque devient **Optelya**.

### Rupture de déploiement

- **Tout ce qui s'appelait `optolia` s'appelle `optelya`** : marque affichée,
  thème (`website/app/themes/optelya`), préfixes du code, groupes ACF
  (`group_optelya_*`), conteneurs Docker, base locale, et **chemins serveur**
  (`$HOME/preprod-optelya`, `$HOME/prod-optelya`). Aucun environnement n'avait
  encore été déployé : rien à migrer. Un environnement local existant doit être
  recréé (`docker compose down -v`, puis `cp .env.example .env`).
- Le paquet Composer devient `rapkalin/optelya`. Le dépôt GitHub garde son nom
  `optelia`.

### Modifié

- **Chaque poussée sur `main` déploie la production**, en plus des tags. C'est
  temporaire, le temps de monter le site : à retirer à la mise en ligne. Les
  contrôles qualité et CodeQL restent obligatoires avant tout envoi.

## 0.2.0

La page d'accueil se contribue section par section.

### Ajouté

- **Sections de l'accueil modifiables** dans *Pages → Accueil* (ACF Pro,
  contenu flexible) : promesse, enjeux et secteurs, résultats chiffrés, apports
  par lecteur, contact. Un contributeur les ajoute, les réordonne, les supprime
  et en modifie chaque texte, lien, carte et étape. Chaque section ne figure
  qu'une fois : elle porte l'ancre que visent les menus.
- **Vidéo de l'éditeur dans le hero**, avec image d'attente : elle démarre
  seule, sauf si le visiteur a demandé moins d'animations, et son bouton
  pause/lecture fonctionne. Sans vidéo, l'image d'attente s'affiche ; sans les
  deux, l'emplacement réservé de la maquette.
- **Réglages → Configuration** : accroche, bouton de l'en-tête, téléphone
  (affiché et à composer), titre de la colonne contact, adresse.
- **Menus** (*Apparence → Menus*) : en-tête, deux colonnes du pied de page,
  mentions. Le nom d'un menu de colonne est le titre de la colonne.
- **Contenu initial**, mot pour mot celui de la maquette, posé **une seule fois
  par environnement** : un contenu modifié ou retiré par un contributeur n'est
  jamais rétabli par un déploiement.
- Le hero est obligatoire (il porte le `h1`) et les titres de section aussi ; un
  champ facultatif vide n'affiche aucun bloc vide.

### Modifié

- **ACF Pro est requis** pour afficher les sections. Sans lui, la page garde
  son en-tête et son pied de page, sans erreur. Il se dépose à la main dans
  `shared/plugins/` (licence, hors dépôt) — voir
  [`readme/deploiement.md`](readme/deploiement.md).

### Corrigé

- La classe `page` des gabarits génériques entrait en collision avec la classe
  que WordPress pose sur le `<body>` des pages : tout le site prenait une marge.

### Limites connues

- **La licence ACF Pro s'active par WP-CLI**, pas depuis l'admin — voir
  [`readme/deploiement.md`](readme/deploiement.md). Licence pour Optelya à
  confirmer.
- Les libellés du formulaire de contact restent dans le code : ils sont le
  contrat du traitement de l'envoi, encore à écrire. Le formulaire n'envoie
  toujours rien.

## 0.1.0

Première version : le socle du site et la page d'accueil de la maquette UI.

### Ajouté

- **Socle WordPress** repris de LCDS : Bedrock (cœur et dépendances par
  Composer), configuration par `.env` et par environnement, environnement
  Docker (PHP 8.5, Apache, MySQL 8.4, phpMyAdmin, Node).
- **Page d'accueil** conforme à la maquette `ux/accueil-ui/index.html` :
  en-tête, promesse et appel « Parler à un expert », trois portes par enjeu,
  entrée par secteur, trois résultats chiffrés, apports par lecteur, bloc
  contact et pied de page.
- **Numéro de version** affiché dans le pied de page, sur tous les
  environnements.
- **Polices hébergées sur le site** (Archivo, IBM Plex Sans, IBM Plex Mono) :
  aucun appel à Google Fonts.
- **Sécurité** : en-têtes HTTP et CSP en observation (`.htaccess`), XML-RPC
  coupé, énumération des comptes bloquée, version de WordPress retirée de
  l'en-tête des pages et des flux.
- **Préprod non indexée** par les moteurs de recherche.
- **CI GitHub Actions** : style, types et analyse PHP, tests, CVE des
  dépendances, détection de secrets, build front, CodeQL. **Aucun déploiement
  ne part si un contrôle échoue.**
- **Déploiement** : préprod à chaque poussée sur `develop`, production à chaque
  tag, avec sauvegarde de la release précédente. Le tag doit être la version
  de `composer.json` et pointer sur `main`.

### Limites connues

- **Le formulaire de contact n'envoie rien.** Comme dans la maquette, son
  bouton ne soumet pas. Son branchement (envoi, anti-spam, RGPD) est à faire.
- **Le contenu n'est pas modifiable depuis l'administration** (levé en 0.2.0).
- **Les liens mènent aux sections de l'accueil**, comme dans la maquette :
  les autres pages n'existent pas encore.
- **Valeurs à fournir par le client**, affichées entre crochets : numéro de
  téléphone, adresse, délai de réponse. Le lien d'appel pointe sur un numéro
  factice.
- **Le visuel du hero est un emplacement réservé** : pas encore de vidéo
  d'éditeur, et son bouton pause n'agit pas.
- **Couleurs et polices** : ambiance d'exemple de la maquette, non validée par
  le client. Elles sont toutes déclarées dans un seul fichier
  (`assets/styles/basics/_variables.scss`).
