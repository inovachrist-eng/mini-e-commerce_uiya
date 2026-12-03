# mini-e-commerce_uiya

Mini site e-commerce de chaussures (**Inova Ecommerce**) développé dans le cadre du cours de **Technologies DevOps** (L2).

Le site fonctionne sans base de données ni espace d'administration : le catalogue est chargé depuis un fichier JSON local, et le panier ainsi que l'historique des commandes confirmées sont gérés en session PHP.

## Auteurs

- **Kouadio Ahibé Christ Famien**
- **Dione Al Moustapha**
- **Koffi Gnessoa Kouakou Jean Ézéchiel**

## Télécharger l'image Docker (Release 1)

<p align="center">
  <a href="https://github.com/inovachrist-eng/mini-e-commerce_uiya/releases/latest/download/mini-e-commerce-docker.zip">
    <img src="https://img.shields.io/badge/T%C3%A9l%C3%A9charger%20Release%201-Docker%20.zip-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Télécharger la Release 1 (Docker .zip)">
  </a>
</p>

<p align="center">
  <a href="https://github.com/inovachrist-eng/mini-e-commerce_uiya/releases/tag/v1.0.0">Voir la Release 1 (v1.0.0) sur GitHub</a>
</p>

Pour lancer le site en 30 secondes depuis l'archive `.zip` :

```bash
unzip mini-e-commerce-docker.zip
docker load -i mini-e-commerce-image.tar
docker run --rm -p 8080:8080 mini-e-commerce:v1.0.0
```

Ouvrir ensuite `http://localhost:8080/` dans le navigateur.

## Fonctionnalités

- **Accueil / Catalogue (`index.php`)** : affichage des 3 catégories (22 chaussures), ajout au panier et réglage direct des quantités (`-` / `+`)
- **Panier (`panier.php`)** : compteur d'articles, liste détaillée, modification des quantités, suppression, vidage et total en FCFA
- **Confirmation (`confirmer.php`)** : récapitulatif et validation du panier (archivage dans `$_SESSION['historique']` puis vidage du panier)
- **Historique (`historique.php`)** : consultation des commandes confirmées de la session
- **Navigation commune (`header.php`, `footer.php`)** : badge dynamique du panier et accès direct à l'historique

## Arborescence

```text
Projet_groupe/
├── croquis/                           # Maquettes HTML (Tailwind CDN)
│   ├── index.html                     # Maquette accueil / catalogue
│   ├── panier.html                    # Maquette panier
│   ├── confirmer.html                 # Maquette confirmation
│   └── public/image/                  # Images des maquettes
├── frontend/                          # Application PHP + Tailwind CSS v4
│   ├── input.css                      # Point d'entrée Tailwind CSS
│   ├── package.json                   # Scripts npm (dev / build)
│   └── src/
│       ├── index.php                  # Redirection vers pages/index.php
│       ├── data.json                  # Catalogue (3 catégories, 22 produits)
│       ├── style.css                  # CSS compilé par Tailwind
│       ├── components/
│       │   ├── header.php             # Barre de navigation + compteur panier
│       │   └── footer.php             # Pied de page minimaliste
│       ├── includes/
│       │   └── cart-gestion.php       # Logique panier et historique en session
│       ├── pages/
│       │   ├── index.php              # Boutique / catalogue
│       │   ├── panier.php             # Panier
│       │   ├── confirmer.php          # Confirmation du panier
│       │   └── historique.php         # Historique des commandes confirmées
│       └── public/image/
│           ├── home1.jpeg             # Visuel d'accueil
│           └── chaussures/            # 22 photos produits
└── data.json.example                  # Exemple de structure JSON
```

## Stack technique

| Couche | Technologie |
| --- | --- |
| Maquettes | HTML5, Tailwind CSS (CDN) |
| Frontend | PHP 8+ (sessions natives), Tailwind CSS v4 (`@tailwindcss/cli`, Node.js) |
| Données | Fichier JSON local (`frontend/src/data.json`) + sessions PHP (pas de SGBD) |

## Lancer le projet

### Prérequis

- PHP 8+ (`php -v`)
- Node.js 18+ (pour compiler Tailwind CSS dans `frontend/`)

### Frontend (`frontend/`)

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

### Lancer avec Docker

```bash
docker compose up --build
```

Ouvrir `http://localhost:8080/` (redirige vers `/pages/index.php`). Pour arrêter : `docker compose down`.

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
- [x] Compilation Tailwind CSS v4 dans `frontend/`
- [x] Composants communs (`header`, `footer`) et pages PHP (`index`, `panier`, `confirmer`, `historique`)
- [x] Gestion du panier et de l'historique en session PHP (`includes/cart-gestion.php`)

## Licence

Projet pédagogique — usage éducatif uniquement.
