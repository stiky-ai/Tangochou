# API Tangochou

API JSON PHP à héberger sur AlwaysData, séparément du frontend GitHub Pages.

## Installation

1. Déployer le contenu de `api/` sous le chemin HTTPS `/api` du site AlwaysData `tangochou.alwaysdata.net` avec une version de PHP qui fournit `mysqli` et `mbstring`.
2. Copier `config.example.php` en `config.local.php` sur le serveur et y renseigner les paramètres MySQL, une clé aléatoire dédiée au rate-limit, les origines autorisées, le chemin public de l’API et les comptes autorisés à éditer les paroles. Ne jamais committer `config.local.php`.
3. Exécuter `migrations/001_api_tokens.sql` une fois sur la base Tangochou.
4. Vérifier `GET https://tangochou.alwaysdata.net/api/health`.
5. Définir `VITE_API_BASE_URL=https://tangochou.alwaysdata.net/api` pour le build frontend et s’assurer que cette origine frontend est dans `allowed_origins`.

L’API utilise la table `Users` existante et les tables de contenu/progression existantes. Les anciens mots de passe MD5 sont re-hachés avec `password_hash()` après une connexion réussie ; les nouveaux comptes utilisent directement le hachage PHP moderne. Les échecs d’authentification sont limités à dix par adresse réseau sur une fenêtre de quinze minutes, avec l’adresse stockée sous forme de HMAC. Prévoyez une sauvegarde MySQL avant le premier déploiement.

## Routes

- `POST /auth/register`, `POST /auth/login`, `POST /auth/logout`, `GET /auth/me`
- `POST /auth/public-session` when `enable_public_stiky_access` is enabled in the server-only config
- `GET /cards/{vocabulary|kanji|hiragana}?mode=all|due`
- `POST /cards/{vocabulary|kanji}` et `PATCH /cards/{kind}/{id}/progress`
- `GET /lyrics`; création et modification réservées aux comptes indiqués dans `admin_usernames`
- `POST|GET|DELETE /tokens/webpaper` pour créer, lister (métadonnées uniquement) ou révoquer le jeton de wallpaper
- `GET /webpaper/card` avec `Authorization: Bearer <jeton-webpaper>` pour obtenir une carte aléatoire.
- `GET /webpaper/cards` avec le même jeton pour obtenir les cartes de vocabulaire du compte, sans identifiant ni données de progression. La réponse contient uniquement `word`, `reading`, `meaning`, `kanjis` et `jlpt`; WebPaper peut ainsi parcourir un mélange sans répétition avant de renouveler son cycle.

Les jetons de session expirent après 12 heures et sont révoqués à la déconnexion. Le jeton WebPaper est affiché une seule fois lors de sa création ; sa valeur n’est stockée en base que sous forme de hash. Il donne uniquement accès au vocabulaire de son propriétaire et peut être révoqué depuis Tangochou. L’endpoint de liste renvoie `cards: []` si le compte n’a aucun mot.

## Origines navigateur

`allowed_origins` doit nommer explicitement l’origine GitHub Pages, le serveur de développement et les origines locales utilisées par WebPaper. Pour WebPaper chargé depuis `file://`, autorisez `null`; pour un wallpaper servi en HTTP local, autorisez uniquement son origine de boucle locale configurée (par défaut `http://127.0.0.1:18762`). L’authentification reste obligatoire pour les routes WebPaper même lorsque CORS autorise une origine.

## Accès public au compte Stiky

Par défaut, `enable_public_stiky_access` est désactivé. Si vous l’activez et définissez `public_username` sur `Stiky`, toute personne peut demander une session sans mot de passe via `POST /auth/public-session`. La session dure 12 heures et le navigateur la conserve localement. Cette session donne les mêmes droits que le compte Stiky, y compris la consultation et la modification des cartes, de la progression, des paroles et des jetons WebPaper. GitHub Pages étant public, CORS ne restreint pas les visiteurs ; n’activez cette option que si cet accès complet est volontaire. Les demandes de session automatique sont limitées par adresse réseau.
