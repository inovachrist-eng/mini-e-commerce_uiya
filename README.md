# mini-e-commerce_uiya

[![Frontend CI](https://github.com/inovachrist-eng/mini-e-commerce_uiya/actions/workflows/frontend-ci.yml/badge.svg)](https://github.com/inovachrist-eng/mini-e-commerce_uiya/actions/workflows/frontend-ci.yml)
[![Docker PR](https://github.com/inovachrist-eng/mini-e-commerce_uiya/actions/workflows/docker-pr.yml/badge.svg)](https://github.com/inovachrist-eng/mini-e-commerce_uiya/actions/workflows/docker-pr.yml)
[![Docker Release](https://github.com/inovachrist-eng/mini-e-commerce_uiya/actions/workflows/docker-release.yml/badge.svg)](https://github.com/inovachrist-eng/mini-e-commerce_uiya/actions/workflows/docker-release.yml)
[![Release v1.0.2](https://img.shields.io/badge/Release-v1.0.2-2496ED)](https://github.com/inovachrist-eng/mini-e-commerce_uiya/releases/tag/v1.0.2)

Mini site e-commerce de chaussures (**Inova Ecommerce**) développé dans le cadre du cours de **Technologies DevOps** (L2).

Le site fonctionne sans base de données ni espace d'administration : le catalogue est chargé depuis un fichier JSON local (`frontend/src/data.json`), et le panier ainsi que l'historique des commandes confirmées sont gérés en session PHP.

## Auteurs

- **Kouadio Ahibé Christ Famien**
- **Dione Al Moustapha**
- **Koffi Gnessoa Kouakou Jean Ézéchiel**

## Télécharger l'image Docker (v1.0.2)

<p align="center">
  <a href="https://github.com/inovachrist-eng/mini-e-commerce_uiya/releases/latest/download/mini-e-commerce-docker.zip">
    <img src="https://img.shields.io/badge/T%C3%A9l%C3%A9charger%20v1.0.2-Docker%20.zip-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Télécharger la version v1.0.2 (Docker .zip)">
  </a>
</p>

<p align="center">
  <a href="https://github.com/inovachrist-eng/mini-e-commerce_uiya/releases/tag/v1.0.2">Voir la Release v1.0.2 sur GitHub</a> ·
  <a href="https://github.com/inovachrist-eng/mini-e-commerce_uiya/releases">Toutes les releases</a>
</p>

Pour lancer le site en 30 secondes depuis l'archive `.zip` (vérifiable avec `SHA256SUMS.txt` fourni dans la release) :

```bash
unzip mini-e-commerce-docker.zip
docker load -i mini-e-commerce-image.tar
docker run --rm -p 8080:8080 mini-e-commerce:v1.0.2
```

Ouvrir ensuite `http://localhost:8080/` dans le navigateur.

## Fonctionnalités

- **Accueil / Catalogue (`index.php`)** : affichage des 3 catégories (22 chaussures), ajout au panier et réglage direct des quantités (`-` / `+`)
- **Panier (`panier.php`)** : compteur d'articles, liste détaillée, modification des quantités, suppression, vidage et calcul du total en FCFA
- **Confirmation (`confirmer.php`)** : récapitulatif et validation du panier (archivage dans `$_SESSION['historique']` puis vidage du panier)
- **Historique (`historique.php`)** : consultation des commandes confirmées de la session
- **Navigation commune (`header.php`, `footer.php`)** : badge dynamique du panier, accès direct à l'historique et compteur de commandes

## Arborescence

```text
mini-e-commerce_uiya/
├── .github/
│   └── workflows/
│       ├── frontend-ci.yml            # Lint PHP, validation JSON/images, build Tailwind, tests panier
│       ├── docker-pr.yml              # Contrôles sécurité Dockerfile, build, smoke test HTTP & artifact .tar
│       └── docker-release.yml         # Build, smoke test, export .zip + SHA256SUMS.txt sur tag v*
├── croquis/                           # Maquettes HTML statiques (Tailwind CDN)
│   ├── index.html
│   ├── panier.html
│   ├── confirmer.html
│   └── public/image/
├── docker/                            # Configuration de conteneurisation sécurisée
│   ├── Dockerfile                     # Build multi-stage (Node 22 + PHP 8.3 Alpine non-root)
│   ├── php.ini                        # Durcissement PHP et sessions dans /tmp
│   └── router.php                     # Routeur PHP bloquant /data.json, /includes/ et /components/ (403)
├── docs/
│   └── DOCUMENTATION.md               # Documentation technique complète et historique du projet
├── frontend/                          # Application PHP + Tailwind CSS v4
│   ├── input.css                      # Police Google Fonts (Poppins), @theme, @layer base et @layer components
│   ├── package.json                   # Scripts npm (dev / build / serve)
│   └── src/
│       ├── index.php                  # Redirection vers pages/index.php
│       ├── data.json                  # Catalogue (3 catégories, 22 produits)
│       ├── style.css                  # CSS compilé par Tailwind
│       ├── components/
│       │   ├── header.php             # Barre de navigation + compteur panier
│       │   └── footer.php             # Pied de page
│       ├── includes/
│       │   └── cart-gestion.php       # Logique panier, historique et helpers URL/échappement
│       ├── pages/
│       │   ├── index.php              # Boutique / catalogue
│       │   ├── panier.php             # Panier
│       │   ├── confirmer.php          # Confirmation du panier
│       │   └── historique.php         # Historique des commandes confirmées
│       └── public/image/
│           ├── home1.jpeg             # Visuel d'accueil
│           └── chaussures/            # 22 photos produits
├── .dockerignore                      # Exclusions du contexte de build Docker
├── data.json.example                  # Exemple de structure JSON
├── docker-compose.yml                 # Orchestration locale durcie (read_only, tmpfs, cap_drop ALL)
└── README.md                          # Documentation principale
```

## Stack technique

| Couche | Technologie |
| --- | --- |
| Maquettes | HTML5, Tailwind CSS (CDN) |
| Frontend | PHP 8+ (sessions natives), Tailwind CSS v4 (`@tailwindcss/cli`, `@layer components`), Google Fonts (`Poppins`) |
| Données | Fichier JSON local (`frontend/src/data.json`) + sessions PHP (pas de SGBD) |
| Conteneurisation | Docker multi-stage (`node:22-slim` → `php:8.3-cli-alpine`), Docker Compose |
| CI/CD | GitHub Actions (`Frontend CI`, `Docker PR`, `Docker Release`) |

## Lancer le projet

### Prérequis

- **Avec Docker** : Docker Engine / Docker Desktop (et Docker Compose)
- **En local sans Docker** : PHP 8+ (`php -v`) et Node.js 18+ (`npm run build` pour compiler Tailwind CSS)

### Lancer avec Docker (recommandé)

```bash
docker compose up --build
```

Ouvrir `http://localhost:8080/` (redirige vers `/pages/index.php`). Pour arrêter : `docker compose down`.

### Frontend (`frontend/`) sans Docker

```bash
cd frontend
npm install
npm run build      # ou npm run dev pour le mode watch
php -S localhost:8001 -t src
```

Ouvrir `http://localhost:8001/` (redirige vers `/pages/index.php`).

### Maquettes (`croquis/`)

```bash
cd croquis
php -S localhost:8000
```

Ouvrir `http://localhost:8000/index.html`.

## Sécurité Docker et CI/CD

### Durcissement du conteneur (`docker/` et `docker-compose.yml`)
- **Build multi-stage** : compilation Tailwind avec `node:22-slim`, puis image finale légère `php:8.3-cli-alpine` sans Node.js ni `node_modules`.
- **Exécution non-root** : utilisateur dédié `appuser` (UID/GID `10001`).
- **Système de fichiers en lecture seule** : `read_only: true` avec `tmpfs` sur `/tmp` (utilisé pour `session.save_path`), `cap_drop: [ALL]` et `no-new-privileges: true`.
- **Protection des routes internes** : `docker/router.php` retourne `403 Forbidden` sur `/data.json`, `/includes/`, `/components/`, les fichiers cachés et les traversées de chemin (`..`).
- **Durcissement PHP** : `docker/php.ini` désactive `expose_php` et `display_errors`, et active `session.cookie_httponly`, `session.cookie_samesite = Lax` et `session.use_strict_mode`.

### Pipelines GitHub Actions (`.github/workflows/`)
- **`frontend-ci.yml`** : vérifie la syntaxe PHP (`php -l`), valide `data.json` et la présence des 22 images, compile Tailwind CSS, teste la logique panier/historique et effectue un smoke test HTTP.
- **`docker-pr.yml`** : audite le `Dockerfile` (non-root, tags explicites, absence de secrets), construit l'image, lance les tests HTTP et publie l'archive `.tar` + `SHA256SUMS.txt` en artifact de PR.
- **`docker-release.yml`** : déclenché sur les tags `v*`, publie automatiquement la GitHub Release avec `mini-e-commerce-docker.zip` (`mini-e-commerce-image.tar` + `INSTALL.txt`) et `SHA256SUMS.txt`.

## Structure des données (`frontend/src/data.json`)

```json
{
  "categorie": [
    {
      "id": 1,
      "name": "Nom de la catégorie",
      "contenue": [
        {
          "id": 1,
          "name": "Nom du produit",
          "price": 15000,
          "desciption": "Description du produit",
          "image": "./public/image/chaussures/nom-du-produit.jpg"
        }
      ]
    }
  ]
}
```

## État d'avancement

- [x] Maquettes HTML (`index`, `panier`, `confirmer`)
- [x] Catalogue JSON et 22 photos produits
- [x] Compilation Tailwind CSS v4, `@layer components` et police Google Fonts (`Poppins`)
- [x] Composants communs (`header`, `footer`) et pages PHP (`index`, `panier`, `confirmer`, `historique`)
- [x] Gestion du panier et de l'historique en session PHP (`includes/cart-gestion.php`)
- [x] Conteneurisation Docker sécurisée et orchestration `docker-compose.yml`
- [x] Pipelines CI/CD GitHub Actions (`Frontend CI`, `Docker PR`, `Docker Release`)
- [x] Publication des Releases Docker (`v1.0.0`, `v1.0.2`) avec archive `.zip` et empreinte `SHA256SUMS.txt`
- [x] Documentation technique complète (`docs/DOCUMENTATION.md`)

## Documentation complète

Pour une explication détaillée de l'architecture, des pages PHP, de `cart-gestion.php`, du design system Tailwind, de la sécurité Docker, des pipelines CI/CD et de l'historique complet du projet, consulter [docs/DOCUMENTATION.md](docs/DOCUMENTATION.md).

## Licence

Projet pédagogique — usage éducatif uniquement.
