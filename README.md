# Tangochou

Outil de révision du vocabulaire japonais, historiquement construit en PHP/MySQL.

## Nouvelle architecture

- `frontend/` : nouvelle interface React + TypeScript + Vite, conçue pour être publiée comme site statique GitHub Pages.
- `api/` : API PHP à héberger avec PHP sur AlwaysData ; elle est seule à se connecter à la base MySQL.
- `Webpaper/` (dépôt séparé) : wallpaper HTML/JavaScript local qui demande, avec un jeton révocable en lecture seule, le vocabulaire du compte via `GET /webpaper/cards` pour alterner médias et flashcards.
- Les anciens scripts PHP à la racine sont conservés pendant la migration ; ils ne sont pas inclus dans l’artefact Pages.

GitHub Pages ne peut pas exécuter PHP ou se connecter directement à MySQL. Ne placez jamais d’identifiants MySQL ou de jeton privé dans le code frontend. Voir [api/README.md](./api/README.md) pour préparer le service PHP.

## Développement frontend

```powershell
Set-Location frontend
npm ci
npm run dev
```

Pour utiliser une autre URL d’API, copiez `frontend/.env.example` vers `frontend/.env.local` et modifiez `VITE_API_BASE_URL`. Le build de production est produit dans `frontend/dist`.

## Publication GitHub Pages

Le workflow `.github/workflows/pages.yml` publie uniquement `frontend/dist` lors d’un push sur `main`. Dans les paramètres du dépôt GitHub, choisissez **Settings > Pages > Build and deployment > GitHub Actions**. La première publication nécessite que l’API AlwaysData et ses origines CORS soient opérationnelles.

## Ancienne application

Les pages PHP et les fichiers SQL historiques restent présents à la racine pour préserver le service existant pendant la migration. Ne publiez pas la racine du dépôt sur Pages et ne basculez pas le site avant d’avoir migré les données, configuré l’API et vérifié les parcours.
