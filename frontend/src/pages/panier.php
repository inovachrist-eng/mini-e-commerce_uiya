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

<body class="min-h-screen w-full bg-blue-950/10 flex flex-col">

  <?php include __DIR__ . '/../components/header.php'; ?>

  <main class="flex-1 w-full pt-24 pb-8 px-4 sm:px-8 md:px-12 lg:px-16 flex flex-col gap-6">

    <section class="w-full border rounded-xl bg-white/50 p-6 flex flex-col gap-6 shadow-sm">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b pb-4">
        <h1 class="font-bold text-3xl uppercase text-blue-800">Mon Panier</h1>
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
             class="inline-flex items-center justify-center rounded-md bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition-colors">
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
            <div class="border rounded-lg bg-white/80 p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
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
                          class="w-9 h-9 rounded-md bg-red-600 text-white font-bold hover:bg-red-700 cursor-pointer">
                    -
                  </button>

                  <span class="min-w-10 text-center font-bold bg-blue-50 border rounded-md py-1 px-2">
                    <?= $item['qty'] ?>
                  </span>

                  <button type="submit" name="action" value="add"
                          class="w-9 h-9 rounded-md bg-blue-600 text-white font-bold hover:bg-blue-700 cursor-pointer">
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
                      class="rounded-md border border-red-600 px-5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                Vider le panier
              </button>
            </form>

            <a href="<?= e(page_url('confirmer.php')) ?>"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition-colors">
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
