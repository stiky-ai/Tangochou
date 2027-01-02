# Tangochou frontend

Client React/TypeScript/Vite. Le backend PHP reste séparé et n’est pas inclus dans le déploiement GitHub Pages.

## Lancer et vérifier

```powershell
npm ci
npm run dev
npm run lint
npm run build
```

Pour changer l’URL de l’API, copier `.env.example` vers `.env.local`. Cette valeur est publique dans le JavaScript compilé et ne doit jamais contenir de secret.

Le workflow GitHub Actions de la racine exécute `npm ci` et `npm run build`, puis publie uniquement `dist/`.

La version publique se connecte automatiquement au compte Stiky. Tout visiteur peut consulter et modifier ses cartes, sa progression, ses paroles et ses jetons WebPaper ; ne réutilisez pas ce mode pour un compte contenant des données privées.

L’interface reprend la texture cuir, le logo et les couleurs de progression du site historique. L’accueil affiche la collection de vocabulaire, l’ajout rapide de mots et de kanji, et un accès aux modes de révision.
