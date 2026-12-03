<?php
require_once __DIR__ . '/../includes/cart-gestion.php';

// Traitement des actions dans le panier (+, -, supprimer, vider)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $catId  = (int) ($_POST['cat_id'] ?? 0);
    $prodId = (int) ($_POST['prod_id'] ?? 0);

    if ($action === 'add') {
        cart_add($catId, $prodId, 1);
    } elseif ($action === 'minus') {
        $actuel = cart_qty($catId, $prodId);
        cart_update($catId, $prodId, $actuel - 1);
    } elseif ($action === 'remove') {
        cart_remove($catId, $prodId);
    } elseif ($action === 'clear') {
        cart_clear();
    }

    header('Location: ' . page_url('panier.php'));
    exit;
}

$nbArticles = cart_count();
$items      = cart_items();
$total      = cart_total();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panier</title>
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
</head>

<body class="page-body">

  <?php include __DIR__ . '/../components/header.php'; ?>

  <main class="page-main">

    <section class="section-card">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b pb-4">
        <h1 class="page-title">Mon Panier</h1>
        <p class="text-base font-semibold text-blue-950">
          Nombre d'articles :
          <span class="inline-flex items-center justify-center px-3 py-0.5 rounded-full bg-blue-600 text-white text-sm font-bold">
            <?= $nbArticles ?>
          </span>
        </p>
      </div>

      <?php if (empty($items)): ?>
        <div class="py-12 text-center space-y-4">
          <p class="text-lg text-gray-700">Votre panier est vide pour le moment.</p>
          <a href="<?= e(page_url('index.php')) ?>#product"
             class="btn-primary py-3">
            Parcourir les produits
          </a>
        </div>
      <?php else: ?>
        <div class="flex flex-col gap-4">
          <?php foreach ($items as $item): ?>
            <?php
              $p   = $item['produit'];
              $img = cart_img($p['image']);
            ?>
            <div class="item-card flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
              <div class="flex items-center gap-4">
                <img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>"
                     class="w-20 h-20 object-cover rounded border shrink-0">
                <div>
                  <h2 class="font-semibold text-lg"><?= e($p['name']) ?></h2>
                  <p class="text-xs text-gray-500"><?= e($p['categorie']) ?></p>
                  <p class="text-sm text-gray-700">
                    Prix unitaire : <?= number_format($p['price'], 0, ',', ' ') ?> FCFA
                  </p>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-4 w-full sm:w-auto justify-between sm:justify-end">
                <form method="POST" action="<?= e(page_url('panier.php')) ?>" class="flex items-center gap-2">
                  <input type="hidden" name="cat_id" value="<?= $item['catId'] ?>">
                  <input type="hidden" name="prod_id" value="<?= $item['prodId'] ?>">

                  <button type="submit" name="action" value="minus"
                          class="btn-qty-minus">
                    -
                  </button>

                  <span class="input-qty">
                    <?= $item['qty'] ?>
                  </span>

                  <button type="submit" name="action" value="add"
                          class="btn-qty-plus">
                    +
                  </button>
                </form>

                <p class="font-bold text-blue-800 min-w-28 text-right">
                  <?= number_format($item['sousTotal'], 0, ',', ' ') ?> FCFA
                </p>

                <form method="POST" action="<?= e(page_url('panier.php')) ?>">
                  <input type="hidden" name="cat_id" value="<?= $item['catId'] ?>">
                  <input type="hidden" name="prod_id" value="<?= $item['prodId'] ?>">
                  <button type="submit" name="action" value="remove"
                          class="text-sm text-red-600 underline hover:text-red-800 cursor-pointer">
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="border-t pt-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div>
            <p class="text-sm text-gray-600">Total (<?= $nbArticles ?> article<?= $nbArticles > 1 ? 's' : '' ?>)</p>
            <p class="text-2xl font-bold text-blue-900">
              <?= number_format($total, 0, ',', ' ') ?> FCFA
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <form method="POST" action="<?= e(page_url('panier.php')) ?>">
              <button type="submit" name="action" value="clear"
                      class="btn-outline-danger">
                Vider le panier
              </button>
            </form>

            <a href="<?= e(page_url('confirmer.php')) ?>"
               class="btn-primary">
              Confirmer le panier
            </a>
          </div>
        </div>
      <?php endif; ?>
    </section>

  </main>

  <?php include __DIR__ . '/../components/footer.php'; ?>

</body>
</html>
