<?php
// includes/cart-gestion.php : toute la logique du panier et de l'historique en session

// Démarrer la session une seule fois
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chemin vers le catalogue JSON du projet
const CATALOGUE_PATH = __DIR__ . '/../data.json';


/* ---------- OUTILS ---------- */

// Protège le texte avant de l'afficher en HTML
function e($texte): string
{
    return htmlspecialchars((string) ($texte ?? ''), ENT_QUOTES, 'UTF-8');
}

// Calcule l'URL d'une page dans pages/ (marche même si on ouvre /pages sans "/" à la fin)
function page_url(string $fichier = 'index.php'): string
{
    $dossierPages = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/pages/index.php')), '/');
    return $dossierPages . '/' . ltrim($fichier, '/');
}

// Calcule l'URL d'un fichier dans src/ (style.css, public/image/...)
function asset_url(string $chemin): string
{
    $dossierPages = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/pages/index.php')), '/');
    $dossierSrc   = rtrim(str_replace('\\', '/', dirname($dossierPages)), '/');
    return $dossierSrc . '/' . ltrim($chemin, './');
}

// Adapte le chemin d'une image depuis data.json
function cart_img(string $chemin): string
{
    return asset_url($chemin);
}

// Lit toutes les catégories du fichier data.json
function cart_catalogue(): array
{
    static $categories = null;

    if ($categories !== null) {
        return $categories;
    }

    $json = file_get_contents(CATALOGUE_PATH);
    $data = json_decode($json, true);
    $categories = $data['categorie'] ?? [];

    return $categories;
}

// Crée la clé unique d'une ligne du panier : "1-3" = catégorie 1, produit 3
function cart_key(int $catId, int $prodId): string
{
    return $catId . '-' . $prodId;
}

// Cherche un produit dans le JSON (retourne null s'il n'existe pas)
function cart_find_product(int $catId, int $prodId): ?array
{
    foreach (cart_catalogue() as $cat) {
        if ($cat['id'] !== $catId) {
            continue;
        }
        foreach ($cat['contenue'] as $p) {
            if ($p['id'] === $prodId) {
                $p['categorie'] = $cat['name'];
                return $p;
            }
        }
    }
    return null;
}


/* ---------- ACTIONS SUR LE PANIER ---------- */

// Ajouter un produit (ou augmenter sa quantité)
function cart_add(int $catId, int $prodId, int $qty = 1): bool
{
    if ($qty < 1 || cart_find_product($catId, $prodId) === null) {
        return false; // quantité invalide ou produit inexistant
    }

    $key = cart_key($catId, $prodId);
    $_SESSION['panier'][$key] = ($_SESSION['panier'][$key] ?? 0) + $qty;
    return true;
}

// Modifier la quantité : 0 ou moins supprime la ligne
function cart_update(int $catId, int $prodId, int $qty): bool
{
    $key = cart_key($catId, $prodId);

    if (!isset($_SESSION['panier'][$key])) {
        return false; // on ne modifie pas ce qui n'est pas dans le panier
    }
    if ($qty <= 0) {
        return cart_remove($catId, $prodId);
    }

    $_SESSION['panier'][$key] = $qty;
    return true;
}

// Supprimer une ligne
function cart_remove(int $catId, int $prodId): bool
{
    $key = cart_key($catId, $prodId);

    if (!isset($_SESSION['panier'][$key])) {
        return false;
    }
    unset($_SESSION['panier'][$key]);
    return true;
}

// Vider tout le panier
function cart_clear(): void
{
    $_SESSION['panier'] = [];
}


/* ---------- LECTURE DU PANIER ---------- */

// Quantité d'un produit précis dans le panier (0 s'il n'y est pas)
function cart_qty(int $catId, int $prodId): int
{
    $key = cart_key($catId, $prodId);
    return $_SESSION['panier'][$key] ?? 0;
}

// Nombre total d'articles (pour afficher un badge dans le header et dans le panier)
function cart_count(): int
{
    return array_sum($_SESSION['panier'] ?? []);
}

// Liste détaillée : chaque ligne avec le produit, la quantité et le sous-total
function cart_items(): array
{
    $items = [];

    foreach ($_SESSION['panier'] ?? [] as $key => $qty) {
        [$catId, $prodId] = array_map('intval', explode('-', $key));
        $produit = cart_find_product($catId, $prodId);

        if ($produit === null) {
            continue; // le produit a disparu du JSON : on l'ignore
        }

        $items[] = [
            'catId'     => $catId,
            'prodId'    => $prodId,
            'produit'   => $produit,
            'qty'       => $qty,
            'sousTotal' => $produit['price'] * $qty,
        ];
    }
    return $items;
}

// Total général
function cart_total(): int
{
    return array_sum(array_column(cart_items(), 'sousTotal'));
}


/* ---------- HISTORIQUE EN SESSION ---------- */

// Confirme le panier actuel : l'ajoute dans $_SESSION['historique'] puis vide le panier
function cart_confirm(): bool
{
    $items = cart_items();

    if (empty($items)) {
        return false;
    }

    if (!isset($_SESSION['historique'])) {
        $_SESSION['historique'] = [];
    }

    $_SESSION['historique'][] = [
        'id'    => count($_SESSION['historique']) + 1,
        'date'  => date('d/m/Y H:i'),
        'count' => cart_count(),
        'total' => cart_total(),
        'items' => $items,
    ];

    cart_clear();
    return true;
}

// Retourne la liste des paniers confirmés (du plus récent au plus ancien)
function historique_list(): array
{
    return array_reverse($_SESSION['historique'] ?? []);
}
