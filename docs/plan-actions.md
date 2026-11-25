# Plan d'actions — thème `mytheme` (Rootshakers)

Objectif : fiabiliser le site pour qu'un admin non développeur puisse gérer concerts, musiques et photos sans friction.

Règles de travail :

- 1 tâche = 1 branche = 1 commit (ou PR) au format Conventional Commits.
- Tester chaque tâche **connecté** à l'admin **et** en navigation privée (déconnecté).
- Cocher la case une fois la tâche mergée.

Légende priorité : 🔴 bloquant / visible · 🟠 robustesse · 🟡 qualité

---

## Phase 0 — Mettre le projet en sécurité

### T0 🔴 Versionner le thème et le publier sur GitHub

- [ ] `git init` dans `wp-content/themes/mytheme/` (le cœur WP, les plugins tiers et `uploads/` ne sont pas versionnés)
- [ ] `.gitignore` : `.DS_Store`, `node_modules/`, fichiers d'éditeur
- [ ] Commit initial = état actuel **sans modification** (point de retour garanti)
- [ ] Créer le dépôt GitHub (privé conseillé) et pousser `main`

> Pourquoi seulement le thème : c'est le seul code écrit à la main. WordPress et les plugins se réinstallent ; la base et les médias se sauvegardent à part (All-in-One WP Migration ou export SQL).

### T1 🟠 Rendre la saisie d'un concert évidente pour l'admin

Diagnostic (25/11/2026) : « Publier » restait grisé parce que le **titre était vide**. Gutenberg désactive la publication d'un contenu sans titre ni contenu. Ce n'est pas un bug, mais le piège est réel pour un admin non développeur.

- [x] Cause identifiée : titre non renseigné
- [ ] Placeholder explicite sur le titre (filtre `enter_title_here`, ex. « Ex : Rootshakers au Printemps de Bourges »)
- [ ] Ajouter `'required' => 1` sur les champs Date, Ville et Salle
- [ ] *(Option)* Passer le CPT en éditeur classique (filtre `use_block_editor_for_post_type`) : seuls les champs ACF comptent, et l'écran est plus simple
- [ ] *(Option)* Générer le titre automatiquement depuis Ville + Salle s'il est vide (hook `wp_insert_post_data`)

Critère de fin : un admin crée un concert sans aide, du premier coup.

> Note : WordPress est passé en 7.1.5, alors qu'ACF 6.7.0 est « Tested up to: 6.9 ». À surveiller lors des mises à jour (cf. T16).

---

## Phase 1 — Bugs visibles

### T2 🔴 Faire fonctionner le JS quand l'admin est connecté

- [ ] Déplacer le script inline de `footer.php` vers `main.js`
- [ ] Le charger via `wp_enqueue_script('mytheme-main', …, [], filemtime(…), ['in_footer' => true])`
- [ ] Supprimer les conditions `!is_admin()` / `!is_admin_bar_showing()`

Critère : lecteur audio, modale galerie et clic sur le logo fonctionnent connecté **et** déconnecté.

### T3 🔴 Concerts : état vide et bonne date du jour

- [ ] Remplacer `date('Ymd')` par `current_time('Ymd')` (fuseau `Europe/Paris` des réglages WP)
- [ ] Afficher « Pas de date prévue pour le moment » quand aucun concert n'est à venir

### T4 🔴 Ne plus exposer de pages concert vides

- [ ] Dans `register_post_type('concert')` : `'publicly_queryable' => false`, `'has_archive' => false` (garder `show_ui => true`)
- [ ] Retirer `'taxonomies' => ['category']` (champ inutile pour l'admin)
- [ ] Réenregistrer les permaliens (Réglages → Permaliens → Enregistrer) pour vider les règles de réécriture

### T5 🔴 Remplacer le `index.php` provisoire

- [ ] `index.php` : template générique propre (titre + contenu) au lieu de « MyTheme is active »
- [ ] Ajouter un `404.php` simple avec un lien vers l'accueil
- [ ] Vérifier l'affichage de la page « Politique de confidentialité »

---

## Phase 2 — Robustesse et maintenabilité

### T6 🟠 Versionner les champs ACF (Local JSON)

- [ ] Créer `mytheme/acf-json/`
- [ ] Dans l'admin ACF, ré-enregistrer chaque groupe (Concert, Contact, Musique) → fichiers JSON générés
- [ ] Commiter les JSON

Doc : https://www.advancedcustomfields.com/resources/local-json/

### T7 🟠 Nettoyer le chargement des assets

- [ ] Un seul `wp_enqueue_style` pour `style.css` (le thème n'est pas un thème enfant)
- [ ] Ajouter `preconnect` vers `fonts.gstatic.com`, ou héberger les polices localement (RGPD)

### T8 🟠 Sécuriser les champs musique

- [ ] Restreindre `track_N_file` aux types `mp3, m4a, ogg, wav` (réglage du champ ACF)
- [ ] Ajouter une consigne dans le champ (« Fichier audio MP3, 10 Mo max »)
- [ ] *(Optionnel)* Remplacer les 6 champs fixes par un CPT « Morceau » (ordre via `menu_order`) si plus de 6 titres sont nécessaires (le Repeater est payant, il demande ACF Pro)

### T9 🟠 Échappement

- [ ] `front-page.php` : `<meta itemprop="name" content="<?php the_title_attribute(); ?>">`
- [ ] `esc_url()` autour des `get_stylesheet_directory_uri()` affichés

---

## Phase 3 — Qualité, accessibilité, SEO

### T10 🟡 Accessibilité

- [ ] Playlist : `<button>` dans chaque `<li>` (utilisable au clavier), état « en cours de lecture »
- [ ] Modale : bouton de fermeture `<button aria-label="Fermer">`, fermeture avec la touche Échap, `alt` sur l'image

### T11 🟡 Galerie

- [ ] Récupérer les ID d'images (et non les seules URL) pour utiliser le texte alternatif saisi dans l'admin
- [ ] `loading="lazy"` + `srcset` via `wp_get_attachment_image()`

### T12 🟡 HTML invalide

- [ ] Retirer `href=""` sur l'`<img>` Instagram
- [ ] `<img>` de la modale : pas de `src` vide

### T13 🟡 Contenus SEO

- [ ] Harmoniser le style musical (h1 : blues/folk/country/rock ↔ intro : reggae)
- [ ] Rendre le texte d'intro visible ou le retirer (le texte caché uniquement pour le SEO peut être vu comme du cloaking)
- [ ] Décider : activer Yoast (installé mais inactif) ou le supprimer

### T14 🟡 Réseaux sociaux modifiables depuis l'admin

- [ ] Ajouter des champs URL (Instagram, Facebook, YouTube, SoundCloud) au groupe « Contact » de la page Accueil (la page d'options ACF demande ACF Pro)
- [ ] Nettoyer l'URL SoundCloud (paramètres de tracking)

### T15 🟡 Ménage CSS / assets

- [ ] Corriger `clamp(450px, 20vw, 220px)` et `clamp(350px, …)` (min > max)
- [ ] Supprimer le CSS mort : `.main-nav`, `.band-title`, `.music-player*`, `.audio-player`
- [ ] Supprimer les images inutilisées : `band.png`, `gta_band*.png`, `rs_bg*.png`, `play-icon.png`
- [ ] Supprimer `<nav>` vide ou le remplir ; renseigner `Author` dans l'en-tête de `style.css`

### T16 🟡 Préparation à la mise en production

- [ ] Désactiver All-in-One WP Migration après migration et supprimer `wp-content/ai1wm-backups/`
- [ ] Vérifier `WP_DEBUG` à `false` et `WP_ENVIRONMENT_TYPE` à `production` sur le serveur
- [ ] Mettre à jour ACF / WordPress sur un environnement de test avant la prod (cf. T1)
