# Documentation Complète — `mini-e-commerce_uiya` (Inova Ecommerce)

Cette documentation rassemble l'ensemble des choix techniques, fonctionnels, architecturaux, de sécurité, de conteneurisation Docker, de CI/CD et l'historique complet du projet **Inova Ecommerce**, réalisé dans le cadre du cours de **Technologies DevOps (L2)**.

---

## Table des matières

1. [Présentation générale et équipe](#1-présentation-générale-et-équipe)
2. [Architecture globale du projet](#2-architecture-globale-du-projet)
3. [Maquettes statiques (`croquis/`)](#3-maquettes-statiques-croquis)
4. [Application Frontend PHP (`frontend/src/`)](#4-application-frontend-php-frontendsrc)
5. [Logique métier et gestion de session (`cart-gestion.php`)](#5-logique-métier-et-gestion-de-session-cart-gestionphp)
6. [Catalogue JSON (`data.json` et `data.json.example`)](#6-catalogue-json-datajson-et-datajsonexample)
7. [Design System Tailwind CSS v4 (`frontend/input.css`)](#7-design-system-tailwind-css-v4-frontendinputcss)
8. [Conteneurisation et sécurité Docker (`docker/` et `docker-compose.yml`)](#8-conteneurisation-et-sécurité-docker-docker-et-docker-composeyml)
9. [Pipelines CI/CD et Release (`v1.0.0`)](#9-pipelines-cicd-et-release-v100)
10. [Historique complet du développement](#10-historique-complet-du-développement)

---

## 1. Présentation générale et équipe

**Inova Ecommerce** (`mini-e-commerce_uiya`) est un mini site e-commerce de vente de chaussures conçu sans base de données relationnelle ni panneau d'administration :

- Le **catalogue** est stocké localement au format JSON (`frontend/src/data.json`).
- Le **panier** et l'**historique des commandes confirmées** reposent entièrement sur les **sessions natives PHP** (`$_SESSION`).
- Le **rendu visuel** s'appuie sur **Tailwind CSS v4** compilé en CSS statique et sur la police **Poppins** (Google Fonts).
- L'**exécution en production / évaluation** est packagée dans une image Docker durcie et distribuée via GitHub Releases.

### Auteurs
- **Kouadio Ahibé Christ Famien** (`inovachrist-eng` / `inova`)
- **Dione Al Moustapha** (`dionembacke2021-lgtm`)
- **Koffi Gnessoa Kouakou Jean Ézéchiel** (`koffijeanezechiel7-hash` / `koffi`)

---

## 2. Architecture globale du projet

```text
mini-e-commerce_uiya/
├── .github/workflows/          # Automatisation CI/CD (Frontend CI, Docker PR, Docker Release)
├── croquis/                    # Maquettes HTML initiales avec Tailwind CDN
├── docker/                     # Dockerfile multi-stage, php.ini durci, routeur anti-accès direct
├── docs/                       # Documentation complète du projet
├── frontend/                   # Application PHP + configuration Tailwind CSS v4
│   ├── input.css               # Source CSS (Google Fonts, @theme, @layer base, @layer components)
│   ├── package.json            # Dépendances @tailwindcss/cli & tailwindcss (^4.3.5)
│   └── src/                    # Racine web PHP servie par le serveur intégré
│       ├── index.php           # Redirection vers /pages/index.php
│       ├── data.json           # Catalogue (3 catégories, 22 produits)
│       ├── style.css           # Feuille CSS minifiée générée
│       ├── components/         # header.php et footer.php
│       ├── includes/           # cart-gestion.php (moteur métier et sessions)
│       ├── pages/              # index.php, panier.php, confirmer.php, historique.php
│       └── public/image/       # Visuel home1.jpeg et 22 photos dans chaussures/
├── .dockerignore               # Exclusion des fichiers inutiles/sensibles du build Docker
├── .gitignore                  # Exclusion de node_modules/
├── data.json.example           # Gabarit de structure JSON
├── docker-compose.yml          # Configuration locale durcie pour exécuter le conteneur
└── README.md                   # Page d'accueil du dépôt et lien direct vers la Release 1
```

### Flux d'une requête utilisateur

```text
Navigateur ──► http://localhost:8080/
                  │
                  ▼
          [docker/router.php] ──► Bloque /data.json, /includes/*, /components/*, .* et .. (HTTP 403)
                  │
                  ▼ (route autorisée)
        [frontend/src/index.php] ──► Redirige (Location) vers /pages/index.php
                  │
                  ▼
         [pages/*.php] ──► require_once includes/cart-gestion.php (session_start + JSON)
                  │
                  ├──► include components/header.php (compteurs panier & historique)
                  ├──► Traitement POST (PRG : Post/Redirect/Get pour éviter les doubles soumissions)
                  └──► include components/footer.php
```

---

## 3. Maquettes statiques (`croquis/`)

Avant le développement PHP, l'interface a été prototypée dans le dossier `croquis/` à l'aide de HTML5 et de Tailwind CSS via CDN :

- `croquis/index.html` : maquette de la page d'accueil et du catalogue horizontal par catégorie.
- `croquis/panier.html` : maquette de la liste du panier et du calcul du total.
- `croquis/confirmer.html` : maquette de l'écran de confirmation.
- `croquis/public/image/home1.jpeg` : image de présentation du bloc d'accueil (hero).

Ce dossier sert de référence visuelle et peut être lancé indépendamment avec `php -S localhost:8000` dans `croquis/`.

---

## 4. Application Frontend PHP (`frontend/src/`)

### Point d'entrée et navigation
- **`frontend/src/index.php`** : détecte automatiquement le préfixe de chemin via `$_SERVER['SCRIPT_NAME']` et redirige vers `pages/index.php`.
- **`frontend/src/components/header.php`** : barre de navigation fixe (`backdrop-blur-2xl`), affiche le nom **Inova Ecommerce**, le lien **Panier** avec le badge dynamique `$nbPanier = cart_count()`, et le lien **Historique** avec le compteur `$nbHistorique = count(historique_list())` lorsqu'au moins une commande a été confirmée.
- **`frontend/src/components/footer.php`** : pied de page affichant la marque et l'année courante (`date('Y')`).

### Les 4 pages applicatives (`frontend/src/pages/`)

1. **`pages/index.php` (Accueil & Catalogue)**
   - Affiche une section hero (*Inova Ecommerce — Toujours disponible pour vous*) avec un bouton d'ancrage `#product` et le visuel `home1.jpeg`.
   - Parcourt les 3 catégories issues de `cart_catalogue()` et affiche chaque chaussure dans un défilement horizontal.
   - Gère les requêtes `POST` (`action = add` ou `action = minus`) avec redirection vers `#prod-<catId>-<prodId>` (pattern Post/Redirect/Get).
   - Affiche soit le bouton **Ajouter au panier** (`$qty === 0`), soit les contrôles `-`, quantité actuelle, `+`.

2. **`pages/panier.php` (Gestion du panier)**
   - Affiche le nombre total d'articles (`cart_count()`), chaque ligne de `cart_items()` (photo, nom, catégorie, prix unitaire, quantité, sous-total) et le total global (`cart_total()`) en **FCFA**.
   - Gère en `POST` quatre actions : `add` (+1), `minus` (-1, supprime si ≤ 0), `remove` (supprime la ligne) et `clear` (vide le panier).
   - Propose un lien vers `confirmer.php`.

3. **`pages/confirmer.php` (Validation de la commande)**
   - Si le panier est vide, propose de retourner à la boutique ou de consulter l'historique.
   - Sinon, affiche le récapitulatif complet et demande confirmation.
   - En `POST` avec `confirmer === 'oui'`, appelle `cart_confirm()` puis redirige vers `historique.php?ok=1`.

4. **`pages/historique.php` (Historique des commandes de la session)**
   - Affiche un bandeau de succès vert si `$_GET['ok']` est présent.
   - Liste les commandes confirmées via `historique_list()` (de la plus récente à la plus ancienne), avec numéro de commande `#id`, date (`d/m/Y H:i`), nombre d'articles, détail des produits et total en FCFA.

---

## 5. Logique métier et gestion de session (`cart-gestion.php`)

Le fichier `frontend/src/includes/cart-gestion.php` centralise toute la logique applicative :

### Démarrage et constante
- Démarre la session PHP uniquement si `session_status() === PHP_SESSION_NONE`.
- Définit `CATALOGUE_PATH = __DIR__ . '/../data.json'`.

### Fonctions utilitaires et sécurité XSS
| Fonction | Rôle |
| --- | --- |
| `e($texte): string` | Échappe toute chaîne via `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` contre les failles XSS. |
| `page_url(string $fichier = 'index.php'): string` | Construit dynamiquement l'URL relative d'une page dans `pages/` même depuis `/pages`. |
| `asset_url(string $chemin): string` | Résout les URLs des ressources dans `src/` (`style.css`, `public/image/...`). |
| `cart_img(string $chemin): string` | Adapte le chemin d'image provenant de `data.json` via `asset_url()`. |
| `cart_catalogue(): array` | Charge et met en cache statique (`static $categories`) le tableau `categorie` de `data.json`. |
| `cart_key(int $catId, int $prodId): string` | Génère la clé composite `"catId-prodId"` (ex. `"1-3"`). |
| `cart_find_product(int $catId, int $prodId): ?array` | Recherche un produit dans le catalogue et injecte sa catégorie (`$p['categorie']`). |

### Actions sur `$_SESSION['panier']`
- `cart_add(int $catId, int $prodId, int $qty = 1): bool` : vérifie que `$qty >= 1` et que le produit existe dans `data.json`, puis incrémente `$_SESSION['panier']["$catId-$prodId"]`.
- `cart_update(int $catId, int $prodId, int $qty): bool` : met à jour la quantité d'une ligne existante ; si `$qty <= 0`, délègue à `cart_remove()`.
- `cart_remove(int $catId, int $prodId): bool` : supprime l'entrée du panier si elle existe.
- `cart_clear(): void` : réinitialise `$_SESSION['panier'] = []`.

### Lecture et validation vers `$_SESSION['historique']`
- `cart_qty(int $catId, int $prodId): int` : retourne la quantité d'un article (0 si absent).
- `cart_count(): int` : somme de toutes les quantités du panier (`array_sum`).
- `cart_items(): array` : reconstruit la liste enrichie (`catId`, `prodId`, `produit`, `qty`, `sousTotal`) en ignorant les produits absents du JSON.
- `cart_total(): int` : somme des `sousTotal`.
- `cart_confirm(): bool` : refuse un panier vide, enregistre un nouvel objet commande (`id`, `date`, `count`, `total`, `items`) dans `$_SESSION['historique']`, puis vide le panier avec `cart_clear()`.
- `historique_list(): array` : retourne `array_reverse($_SESSION['historique'] ?? [])` (ordre antéchronologique).

---

## 6. Catalogue JSON (`data.json` et `data.json.example`)

Le catalogue `frontend/src/data.json` contient **3 catégories** et **22 produits** avec leurs visuels dans `frontend/src/public/image/chaussures/` :

1. **Sneakers & Baskets** (`id: 1`) — 8 produits
2. **Bottes & Bottines** (`id: 2`) — 7 produits
3. **Sandales & Mules** (`id: 3`) — 7 produits

Chaque produit suit le format documenté dans `data.json.example` (`id`, `name`, `price` entier en FCFA, `desciption`, `image`).  
*Remarque : la clé orthographiée `desciption` dans le JSON d'origine est conservée à l'identique dans le code PHP et le validateur CI pour garantir la rétrocompatibilité.*

---

## 7. Design System Tailwind CSS v4 (`frontend/input.css`)

Le CSS est géré par `@tailwindcss/cli` (`^4.3.5`) et `tailwindcss` (`^4.3.5`) définis dans `frontend/package.json` :
- Compilation de production : `npm run build` (`tailwindcss -i ./input.css -o ./src/style.css --minify`)
- Mode développement : `npm run dev` (`--watch`)

Après refactorisation, `frontend/input.css` structure les styles en 4 blocs :

1. **Police Google Fonts** : `@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap");` suivi de `@import "tailwindcss";`.
2. **Thème (`@theme`)** : redéfinit `--font-sans` sur `"Poppins", ui-sans-serif, system-ui, sans-serif`.
3. **Base (`@layer base`)** : applique `font-sans text-blue-950 antialiased` sur `body`.
4. **Composants (`@layer components`)** :
   - **Mise en page récurrente** : `.page-px` (`px-4 sm:px-8 md:px-12 lg:px-16`), `.page-body`, `.page-main`.
   - **Conteneurs et titres** : `.section-card`, `.item-card`, `.page-title`.
   - **Boutons** : `.btn-primary`, `.btn-outline-primary`, `.btn-outline-danger`, `.btn-qty-minus`, `.btn-qty-plus`.
   - **Composants d'inputs** : `.input-label`, `.input-field`, `.input-qty` (utilisé pour l'affichage uniforme des quantités dans le catalogue et le panier).

---

## 8. Conteneurisation et sécurité Docker (`docker/` et `docker-compose.yml`)

### `docker/Dockerfile` (Build multi-stage)
1. **Stage `assets` (`node:22-slim`)** : copie `package.json`, `input.css` et `src/`, exécute `npm install --no-audit --no-fund && npm run build` pour produire `/build/src/style.css`.
2. **Stage final (`php:8.3-cli-alpine`)** :
   - Crée un groupe et un utilisateur non privilégiés `appuser` (UID/GID `10001`).
   - Copie `docker/php.ini` vers `/usr/local/etc/php/conf.d/99-security.ini`.
   - Copie `docker/router.php`, `frontend/src` et le `style.css` compilé depuis le stage `assets` avec propriété `appuser:appuser`.
   - Bascule sur `USER appuser`, expose `8080`, définit un `HEALTHCHECK` PHP sur `http://127.0.0.1:8080/pages/index.php` toutes les 30 secondes, et démarre `php -S 0.0.0.0:8080 -t /app/src /app/router.php`.

### `docker/php.ini`
- `expose_php = Off`, `display_errors = Off`, `log_errors = On`.
- Cookies de session durcis : `session.cookie_httponly = 1`, `session.cookie_samesite = Lax`, `session.use_strict_mode = 1`, `session.use_only_cookies = 1`.
- `session.save_path = "/tmp"` (compatible avec un système de fichiers racine en lecture seule).

### `docker/router.php`
- Normalise `REQUEST_URI` et bloque avec `403 Forbidden` tout accès HTTP direct à `/data.json`, `/includes`, `/includes/*`, `/components`, `/components/*`, aux chemins contenant `/.` (fichiers cachés) ou `..` (path traversal).

### `docker-compose.yml` et `.dockerignore`
- `docker-compose.yml` lance le service `web` sur le port `8080:8080` avec `read_only: true`, `tmpfs: [/tmp]`, `security_opt: [no-new-privileges:true]`, `cap_drop: [ALL]`, un `healthcheck` et `restart: unless-stopped`.
- `.dockerignore` exclut `.git`, `.github`, `croquis`, `frontend/node_modules`, `frontend/package-lock.json`, `*.md`, `.env*`, `*.zip`, `*.tar` et `docker-compose.yml`.

---

## 9. Pipelines CI/CD et Release (`v1.0.0`)

Trois workflows GitHub Actions assurent la qualité et la livraison continue :

1. **`.github/workflows/frontend-ci.yml` (`Frontend CI`)**
   - Déclenché sur `push` / `pull_request` touchant `frontend/**`, `data.json.example` ou le workflow lui-même.
   - Vérifie : `php -l` sur tous les fichiers PHP, validité JSON et présence des 22 images, `npm install` + `npm run build` Tailwind, tests unitaires PHP (`cart_add`, `cart_count`, `cart_update`, `cart_total`, `cart_confirm`, `historique_list`), et smoke test HTTP des routes principales sur `127.0.0.1:8001`.

2. **`.github/workflows/docker-pr.yml` (`Docker PR`)**
   - Déclenché sur les Pull Requests vers `main` (et `workflow_dispatch`).
   - Permissions minimales `contents: read`.
   - Contrôles statiques : présence de `USER appuser`, interdiction de `root` et de `:latest`, écoute `0.0.0.0:8080`, absence de `node_modules`/`package-lock.json` et de fichiers `.env`/`.pem`/`.key`.
   - Build l'image `mini-e-commerce:pr`, lance un conteneur durci (`--read-only --tmpfs /tmp --cap-drop ALL --security-opt no-new-privileges`), vérifie `id -u != 0`, `php -l /app/router.php`, les réponses HTTP `200` des pages et `403` des routes bloquées.
   - Exporte `mini-e-commerce-docker-pr.tar` + `SHA256SUMS.txt` en artifact (rétention 7 jours).

3. **`.github/workflows/docker-release.yml` (`Docker Release`)**
   - Déclenché sur tout tag `v*` (ou `workflow_dispatch` avec validation stricte `^v[0-9]+\.[0-9]+\.[0-9]+$`).
   - Permissions `contents: write`.
   - Exécute le build et les mêmes tests de sécurité/HTTP que `Docker PR`.
   - Exporte `mini-e-commerce-image.tar`, génère `INSTALL.txt`, empaquette `mini-e-commerce-docker.zip`, calcule `SHA256SUMS.txt` et publie la GitHub Release via `softprops/action-gh-release@v2`.
   - La **Release 1 (`v1.0.0`)** a ainsi été publiée avec `mini-e-commerce-docker.zip` et `SHA256SUMS.txt`, directement accessible via le bouton du `README.md`.

---

## 10. Historique complet du développement

L'évolution du dépôt `mini-e-commerce_uiya` s'est déroulée en **8 Pull Requests** et **1 Release officielle (`v1.0.0`)** :

| Phase / PR | Branche | Auteur(s) | Commits clés & apports |
| --- | --- | --- | --- |
| **Initialisation & Maquettes** (PR #1) | `feature/croquis` | `inovachrist-eng` / `inova` | `54bfe56` (*first commit*), `ba16068` (*update readme and feat croquis*), `cc44e7f` (*finalisation du croquis*), mergé via `ba145b7` (02/12/2026). Création du `README.md` initial et des maquettes HTML `croquis/`. |
| **Frontend PHP & Panier** (PR #2) | `feature/frontend` | `inovachrist-eng` / `inova` | `3ffbebf` (*feat(frontend): ajout du site PHP/Tailwind, panier en session, images et docs*), mergé via `08208d6` (02/12/2026). Mise en place des 4 pages PHP, `cart-gestion.php`, `data.json` (22 chaussures), `data.json.example` et Tailwind CSS v4. |
| **CI Frontend** (PR #3) | `workflow` | `inovachrist-eng` / `inova` | `df8d3a5`, `96b68b0`, `2953e5d`, mergé via `34398ed` (02/12/2026). Ajout et stabilisation de `.github/workflows/frontend-ci.yml`. |
| **Conteneurisation Docker** (PR #4) | `feature/docker` | `koffi` (`koffijeanezechiel7-hash`) | `26da9bf` (`Dockerfile`, `php.ini`, `router.php`), `40a91ae` (`docker-compose.yml`, `.dockerignore`), `6f1b528` (mise à jour `README.md` en UTF-8), mergé via `034ae52` (03/12/2026). |
| **CI Docker PR** (PR #5) | `update/workflow-docker` | `koffi` (`koffijeanezechiel7-hash`) | `d43f882`, `d76f9b4`, mergé via `7da5749` (03/12/2026). Ajout de `.github/workflows/docker-pr.yml` avec contrôles de sécurité et export `.tar`. |
| **Automatisation Release & Release `v1.0.0`** (PR #6 + tag `v1.0.0`) | `feat/release` | `koffi` / `inova` | `9cbbb90` (`docker-release.yml` + bouton HTML de téléchargement dans `README.md`), mergé via `a00cbb0` (03/12/2026). Tag annoté `v1.0.0` poussé ensuite pour publier la Release 1 (`mini-e-commerce-docker.zip` + `SHA256SUMS.txt`). |
| **Refactorisation Tailwind CSS** (PR #7) | `refactor/tailwind-diones` | `Dione al moustapha` (`dionembacke2021-lgtm`) | `fea9613` (import Google Fonts Poppins), `9804cc9` (`@layer components` pour mise en page, boutons et inputs), `5b9c3f3` (application dans les vues PHP), mergé via `14e1fe8` (03/12/2026). |
| **Enrichissement du README** (PR #8) | `uptdatebydiones` | `Dione al moustapha` (`dionembacke2021-lgtm`) | `ab7dc93` (remontée des auteurs en haut du README), `d6959d2` (badges CI/CD, arborescence complète, section sécurité Docker & CI/CD), mergé via `5c3e412` (03/12/2026). |
| **Documentation complète** (PR #9 à suivre) | `add-docs` | `Dione al moustapha` | Rédaction de `docs/DOCUMENTATION.md` couvrant l'ensemble de l'architecture, du code, des workflows, de la sécurité et de l'historique complet du projet. |
