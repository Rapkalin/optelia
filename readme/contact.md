# Formulaire de contact

Section *Contact* de l'accueil (`#expert`). Le traitement est dans
`inc/contact.php`, les règles **pures** (testées sans WordPress) dans
`inc/enums/OptelyaContactForm.php`, `OptelyaContactField.php` et
`OptelyaContactOutcome.php`.

## Parcours

1. Le visiteur remplit 3 champs obligatoires (nom, e-mail, société) et 2
   facultatifs (téléphone, projet).
2. Le formulaire est envoyé **à la page elle-même**, sans JavaScript.
3. Réussite → redirection (303, un rafraîchissement ne renvoie pas la demande)
   vers la page **« Demande envoyée »** (`/contact/demande-envoyee/`, décision
   16, 5.4.0 ; `inc/contact-pages.php`). Si cette page n'est pas publiée, ou
   pour une inscription à un événement : retour sur la page avec
   `?contact=…#contact-status` et le message de confirmation.
4. Échec → la page revient avec le message, les valeurs saisies et les champs
   en défaut signalés (`aria-invalid`), chacun avec un message qui dit quoi
   corriger (RGAA 11.11).

Quand la page revient (échec, inscription), elle revient sur l'ancre `#contact-status` : le message
de résultat, focalisable (`tabindex="-1"`). Le navigateur lui donne le focus à
l'arrivée, sans script, et le titre de la page commence par « Erreur : » ou
« Demande envoyée : ». Viser la section (`#expert`) ne marchait pas : en
suivant l'ancre, le navigateur rendait le focus à la page, après tout script.

La demande part **par e-mail**, via `wp_mail()` (donc le transport de
`rapkalin-mail`). `Reply-To` = l'adresse du visiteur : on lui répond
directement.

## Destinataire

Champ « Destinataire des demandes de contact » de **_Contact →
Configuration_**, réservé aux **administrateurs et éditeurs** (capacité
`optelya_manage_contact`, décision du 09/11/2026). Vide ou invalide : l'adresse
de *Réglages → Général* (`admin_email`).

Il ne faut pas le confondre avec l'**expéditeur** de *Réglages → Email*
(`rapkalin-mail`) : l'un dit qui **reçoit** les demandes, l'autre au nom de
qui partent **tous** les e-mails du site.

Historique : dans le `.env` jusqu'à la 0.18.0, puis dans *Réglages →
Configuration*, ouvert à tous les rôles — un contributeur pouvait donc
détourner les demandes vers sa propre adresse. Déplacé en 0.26.0 ; la valeur
déjà saisie est conservée (même option ACF, `options_contact_recipient`).
Chaque enregistrement est inscrit dans *Outils → Activité* (« Réglages
enregistrés », écran `optelya-contact-settings`, avec son auteur), sans
l'ancienne ni la nouvelle valeur. *Contact → Tableau de bord* affiche
l'adresse en cours.

**Aucune adresse n'est affichée sur le site** : une adresse affichée, même
masquée, finit aspirée par les robots. Le numéro de téléphone a été retiré pour
la même raison de cohérence (décision du 05/11/2026) : en-tête, section Contact
et pied de page ne renvoient plus qu'au formulaire.

## Protections contre les robots

Sans service tiers (ni reCAPTCHA ni Turnstile) : pas de script externe, pas de
cookie, pas de bandeau de consentement.

| Garde-fou | Règle | Réponse au visiteur |
| --- | --- | --- |
| Champ piège | Champ `website` invisible : un humain le laisse vide | **Faux succès** (un robot à qui l'on dit « refusé » s'adapte) ; aucun e-mail |
| Délai minimal | Heure d'affichage signée (HMAC, sel `nonce` de WordPress) ; refus sous **3 s** | « La page a expiré » |
| Jeton expiré ou falsifié | Refus au-delà de **24 h** ou si la signature ne correspond pas | « La page a expiré » |
| Limite d'envois | **5 tentatives par heure** et par adresse IP | « Trop de demandes » |
| Validation serveur | Longueurs maximales, e-mail valide, téléphone en chiffres | Champs signalés |
| Injection d'en-têtes | Retours à la ligne et caractères de contrôle retirés de chaque valeur ; e-mail validé avant `Reply-To` | — |

- **L'IP n'est pas conservée en clair** : hachée avec le sel du site, dans un
  transient qui expire au bout d'une heure.
- **`REMOTE_ADDR` seulement** : `X-Forwarded-For` est saisi par le client. Si le
  site passe un jour derrière un proxy ou un CDN, tous les visiteurs partagent
  l'IP du proxy : la limite serait alors à revoir.
- **Le jeton vit 24 h, le cache de page 12 h** : une page en cache porte un jeton
  figé, qui reste valable. Ne pas allonger le cache au-delà (voir
  [`cache.md`](cache.md)).
- **En IPv6, la limite compte par réseau (/64)** et non par adresse : un abonné
  dispose de tout un /64 (`rapkalin_security_client_ip()`, partagée avec la
  connexion).
- **Nom sans adresse** : `/`, `@` et `www.` y sont refusés. L'e-mail d'inscription
  commence par ce nom et part vers une adresse non vérifiée : un lien en ferait
  un envoi de spam au nom du site.
- **Noms de champs préfixés `contact_`** : `name` est une variable de requête
  publique de WordPress, et l'envoyer transforme la page en 404 (constaté en
  recette).

Si les compteurs montrent des robots qui passent (beaucoup d'« Envoyées »
indésirables), l'étape suivante est Cloudflare Turnstile : clés dans le `.env`,
script tiers, à ajouter au même socle.

## Suivi : *Contact → Tableau de bord*

`admin.php?page=optelya-contact`, menu *Contact* de premier niveau, ouvert aux
administrateurs et aux éditeurs (`optelya_manage_contact` ; le contributeur
reçoit un 403). Il était dans *Outils → Contact*, réservé aux
administrateurs, jusqu'à la 0.25.1.

Un tableau par mois : envoyées, e-mail en échec, champs invalides, page
expirée, remplie trop vite, champ piège, trop d'envois (option
`optelya_contact_stats`, non chargée automatiquement, 24 mois). Le contenu des
demandes vit dans la boîte de réception. Un e-mail en échec est aussi inscrit
dans *Outils → Journal*.

## Données personnelles (4.3.0)

*Contact → Données personnelles* (`admin.php?page=optelya-personal-data`,
éditeur et administrateur ; 403 pour le contributeur), décision du 14/12/2026 :
**une ligne par demande de contact et par inscription**, la plus récente en
tête — formulaire, nom et prénom, e-mail, page du formulaire, son adresse,
reçu le, effacé le. Recherche par nom, e-mail ou page, 50 lignes par page.

- **Ce que le site garde d'une demande de contact** : nom, e-mail, titre et
  adresse de la page du formulaire, date — **pas le message**, ni la société,
  le téléphone ou le projet, qui restent dans l'e-mail reçu. Type de contenu
  privé `optelya_contact_req`, sans écran à lui. Enregistrée seulement si
  l'e-mail est parti.
- **Effacée trois mois après l'envoi** par une tâche quotidienne
  (`optelya_purge_contact_requests`, WP-Cron, comme les inscriptions). Une
  inscription reste trois mois après la fin de son événement (plus bas).
- **« Effacer »** supprime aussitôt une ligne, à la demande de la personne
  (jeton propre à la ligne ; seuls une demande de contact ou une inscription
  peuvent l'être). Une inscription effacée rend sa place.
- *Outils → Exporter / Effacer les données personnelles* trouvent aussi les
  demandes de contact par e-mail.
- Règles pures (durées, recherche) : `inc/enums/OptelyaPersonalData.php`,
  testées par `tests/Unit/PersonalDataTest.php` ; le reste dans
  `inc/personal-data.php`.

**À reporter dans la politique de confidentialité** : la conservation, trois
mois, du nom, de l'e-mail et de la page de chaque demande de contact.

## Tests

`tests/Unit/ContactFormTest.php` : validation, retours à la ligne retirés,
jeton (trop tôt, trop tard, falsifié), compteurs et leur purge. Vérifié en
cassant le code : sans retrait des retours à la ligne, sans contrôle de
signature, sans délai minimal, la suite passe au rouge.

## Inscriptions aux événements

Depuis la 3.4.0, le formulaire d'une fiche événement (inscription « sur le
site Optelya ») est un **formulaire d'inscription** : même bloc, mêmes
protections et mêmes compteurs que le contact, traité par
`inc/registrations.php` ; règles pures dans `inc/enums/OptelyaRegistration.php`
(testées par `tests/Unit/RegistrationTest.php`).

- **Champs** : nom, e-mail, société, fonction (facultative), et une **case
  facultative, jamais cochée d'avance** : « J'accepte qu'Optelya me
  recontacte… » (décision du 12/12/2026). La réponse figure dans l'e-mail et
  dans la liste des inscrits.
- **Places** : facultatives, par événement. Une place est prise **dès la
  demande** (décision 22) ; une inscription mise à la corbeille la rend. À zéro,
  la fiche et sa carte affichent « Complet », le formulaire disparaît (pas de
  liste d'attente, décision 23). L'état est revérifié à l'envoi : date limite,
  début et places.
- **Une adresse = une place** par événement. Une seconde demande de la même
  adresse reçoit la même réponse, sans nouvelle inscription ni e-mail : rien ne
  dit si une adresse est déjà inscrite.
- **E-mails au destinataire de l'événement** : chaque inscription (`Reply-To` =
  la personne, avec le lien vers les inscrits), chaque annulation.
- **E-mails à la personne** (3.5.0, maquette « E-mails des événements ») :
  « demande reçue » à l'envoi, « place confirmée » quand Optelya confirme la
  place dans la liste, **rappel deux jours avant** aux places confirmées, et
  « inscription annulée ». Textes et pied communs dans *Événements → Réglages*,
  onglet « E-mails » ; un texte vide n'envoie rien. Repères : `{participant}`,
  `{événement}`, `{date}`, `{accès}` (champ « Lien de connexion ou adresse
  précise » de l'événement, jamais affiché sur la page ; vide, le lieu) et
  `{annulation}` (lien personnel). `Reply-To` = le destinataire de l'événement.
- **E-mail de test** (3.7.0) : sous l'onglet « E-mails », choisir l'e-mail et
  l'adresse, puis « Envoyer le test ». Même envoi que les vrais
  (`optelya_send_registration_mail()`), textes **enregistrés**, objet précédé de
  « [Test] », repères remplis avec le dernier événement créé (ou un exemple) et
  le nom de l'expéditeur ; le lien `{annulation}` mène à la page de
  l'événement, jamais à un formulaire d'annulation. Réservé à
  `optelya_manage_contact` (éditeur, administrateur) : le contributeur voit les
  réglages, pas de quoi envoyer un e-mail vers n'importe quelle adresse. Les
  champs appartiennent à un formulaire à part (attribut `form`) : un test
  n'enregistre ni ne valide les réglages (`inc/registration-test-mail.php`).
- **Après l'envoi** : `?contact=registered#contact-status`, le message
  « demande reçue » à la place du formulaire.

### Destinataire des inscriptions

Champ « Adresse qui reçoit les inscriptions » **sur chaque événement**, saisi
librement (décision du 14/12/2026, règle « tout par page » ; risque accepté :
quiconque modifie l'événement peut envoyer ses inscriptions ailleurs). Une
nouvelle fiche le reçoit pré-rempli avec le destinataire des demandes de
contact ; vide ou invalide : ce même destinataire.

**Garde-fou** : chaque changement d'adresse est gardé sur l'événement (qui,
quand, adresse d'avant, affichés sous le champ) et signalé par e-mail au
destinataire des demandes de contact. Jusqu'à la 4.0.0, l'adresse se
choisissait dans une liste de *Contact → Configuration* ; la 4.1.0 l'a retirée
et a effacé les adresses choisies puis sorties de la liste, qui étaient
ignorées (`optelya_seed_event_recipients()`).

### Les inscrits : *Événements → Inscriptions*

Réservé aux administrateurs et éditeurs (`optelya_manage_contact`, comme le
menu Contact ; décision du 27/11/2026). Filtre par événement, colonnes nom,
e-mail, société, fonction, recontact, événement, place, date. Actions : **«
Confirmer la place »** (envoie l'e-mail « place confirmée », une fois),
« Remettre à confirmer », corbeille. Une inscription annulée par la personne
est dans la corbeille, place « Annulée par la personne » ; restaurée, elle
redevient « À confirmer ». Pas d'écran de modification, pas de création à la main.
La liste des événements affiche le nombre d'inscrits (et de places).

### Rappel deux jours avant

Tâche horaire (`optelya_remind_registrations`, WP-Cron) : de 48 h avant le
début jusqu'à la fin de ce jour-là, un rappel à chaque place confirmée, une
seule fois (méta `_optelya_reminded`) ; jamais la veille, où « après-demain »
serait faux. Une place confirmée ce jour-là ou après ne reçoit pas de rappel :
son e-mail « place confirmée », envoyé une seule fois, en tient lieu.

### Lien personnel : annuler, ne plus recevoir d'e-mail

Chaque e-mail à la personne porte un lien vers la page de l'événement avec
`?inscription=<ID>&cle=<clé>` : la clé est un HMAC de l'inscription et de
l'adresse, signé avec le sel du site (`OptelyaRegistration::key()`) ; sans
compte ni mot de passe, personne ne devine celle d'un autre. La page
(`registration-cancel.php`, maquette « desinscription ») n'est ni indexée ni
mise en cache. Ouvrir le lien ne fait rien (les antivirus de messagerie
suivent les liens) : il faut cocher et valider.

- **Annuler mon inscription** : place rendue (inscription à la corbeille),
  e-mail « inscription annulée » à la personne, e-mail au destinataire.
- **Ne plus recevoir d'e-mail** : sur toutes les inscriptions de l'adresse,
  plus aucun e-mail (ni confirmation, ni rappel) et l'accord pour être
  recontacté est retiré. Une nouvelle inscription, plus tard, est un nouveau
  choix.

Textes de la page dans *Événements → Réglages*, onglet « Annulation ».

### Durée de conservation : trois mois après l'événement

Décision du 12/12/2026, alignée sur la pratique de la CNIL pour ses propres
événements (référentiel « gestion commerciale » : 3 ans pour la prospection,
inutile ici). Une tâche quotidienne (`optelya_purge_registrations`, WP-Cron)
**efface définitivement** les inscriptions des événements finis depuis trois
mois, corbeille comprise, et celles des événements supprimés.

### WP-Cron et cron du serveur

L'effacement (quotidien) et le rappel (horaire) passent par WP-Cron, que les
visites déclenchent. Si WP-Cron est coupé (`DISABLE_WP_CRON='true'` dans le
`.env`), une tâche cron du serveur doit le lancer, par exemple toutes les
15 minutes :

```
*/15 * * * * cd ~/prod-optelya && php8.5 /usr/bin/wp cron event run --due-now >/dev/null
```

Les erreurs ne sont pas masquées : cron les envoie par e-mail. Vérifier :
`php8.5 /usr/bin/wp cron event list` doit montrer `optelya_purge_registrations` et
`optelya_remind_registrations` avec une prochaine date proche.

*Outils → Exporter / Effacer les données personnelles* retrouvent les
inscriptions d'une adresse (droits d'accès et d'effacement).
