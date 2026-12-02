<?php
require_once __DIR__ . '/../includes/cart-gestion.php';

// Si l'utilisateur clique sur "Oui, confirmer", on enregistre dans $_SESSION['historique']
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirmer'] ?? '') === 'oui') {
    if (cart_confirm()) {
        header('Location: ' . page_url('historique.php') . '?ok=1');
        exit;
    }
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
  <title>Confirmer le panier</title>
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
</head>

<body class="min-h-screen w-full bg-blue-950/10 flex flex-col">

  <?php include __DIR__ . '/../components/header.php'; ?>

  <main class="flex-1 w-full pt-24 pb-8 px-4 sm:px-8 md:px-12 lg:px-16 flex flex-col gap-6">

    <section class="w-full max-w-3xl mx-auto border rounded-xl bg-white/60 p-6 flex flex-col gap-6 shadow-sm">
      <h1 class="font-bold text-3xl uppercase text-blue-800 text-center">Confirmer le panier</h1>

      <?php if (empty($items)): ?>
        <div class="py-8 text-center space-y-4">
          <p class="text-lg text-gray-700">Votre panier est vide, il n'y a rien à confirmer.</p>
          <div class="flex flex-wrap justify-center gap-3">
            <a href="<?= e(page_url('index.php')) ?>#product"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition-colors">
              Retour à la boutique
            </a>
            <a href="<?= e(page_url('historique.php')) ?>"
               class="inline-flex items-center justify-center rounded-md border border-blue-600 px-6 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-50 transition-colors">
              Voir l'historique
            </a>
          </div>
        </div>
      <?php else: ?>
        <p class="text-center text-lg font-medium text-blue-950">
          Voulez-vous confirmer votre panier de <strong><?= $nbArticles ?></strong> article<?= $nbArticles > 1 ? 's' : '' ?> ?
        </p>

        <div class="border rounded-lg bg-white/80 divide-y">
          <?php foreach ($items as $item): ?>
            <div class="p-4 flex items-center justify-between gap-4">
              <div>
                <p class="font-semibold"><?= e($item['produit']['name']) ?></p>
                <p class="text-sm text-gray-600">
                  Quantité : <?= $item['qty'] ?> × <?= number_format($item['produit']['price'], 0, ',', ' ') ?> FCFA
                </p>
              </div>
              <p class="font-bold text-blue-800">
                <?= number_format($item['sousTotal'], 0, ',', ' ') ?> FCFA
              </p>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="flex items-center justify-between border-t pt-4">
          <span class="text-lg font-semibold">Total à confirmer</span>
          <span class="text-2xl font-bold text-blue-900">
            <?= number_format($total, 0, ',', ' ') ?> FCFA
          </span>
        </div>

        <form method="POST" action="<?= e(page_url('confirmer.php')) ?>" class="flex flex-wrap items-center justify-center gap-4 pt-2">
          <button type="submit" name="confirmer" value="oui"
                  class="rounded-md bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition-colors cursor-pointer">
            Oui, confirmer le panier
          </button>

          <a href="<?= e(page_url('panier.php')) ?>"
             class="inline-flex items-center justify-center rounded-md border border-gray-400 bg-white px-6 py-3 text-sm font-semibold text-gray-800 hover:bg-gray-100 transition-colors">
            Non, retourner au panier
          </a>
        </form>
      <?php endif; ?>
    </section>

  </main>

  <?php include __DIR__ . '/../components/footer.php'; ?>

</body>
</html>
