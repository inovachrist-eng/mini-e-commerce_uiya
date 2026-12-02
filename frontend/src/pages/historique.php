<?php
require_once __DIR__ . '/../includes/cart-gestion.php';

$historique = historique_list();
$estConfirme = isset($_GET['ok']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Historique</title>
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
</head>

<body class="min-h-screen w-full bg-blue-950/10 flex flex-col">

  <?php include __DIR__ . '/../components/header.php'; ?>

  <main class="flex-1 w-full pt-24 pb-8 px-4 sm:px-8 md:px-12 lg:px-16 flex flex-col gap-6">

    <?php if ($estConfirme): ?>
      <div class="w-full border border-green-600 bg-green-100 text-green-900 rounded-lg px-4 py-3 text-sm font-medium">
        Votre panier a bien été confirmé et ajouté à l'historique.
      </div>
    <?php endif; ?>

    <section class="w-full border rounded-xl bg-white/50 p-6 flex flex-col gap-6 shadow-sm">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b pb-4">
        <h1 class="font-bold text-3xl uppercase text-blue-800">Historique des commandes</h1>
        <p class="text-sm font-semibold text-blue-950">
          Total : <?= count($historique) ?> commande<?= count($historique) > 1 ? 's' : '' ?>
        </p>
      </div>

      <?php if (empty($historique)): ?>
        <div class="py-12 text-center space-y-4">
          <p class="text-lg text-gray-700">Aucune commande confirmée dans cette session pour le moment.</p>
          <a href="<?= e(page_url('index.php')) ?>#product"
             class="inline-flex items-center justify-center rounded-md bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition-colors">
            Voir les produits
          </a>
        </div>
      <?php else: ?>
        <div class="flex flex-col gap-6">
          <?php foreach ($historique as $commande): ?>
            <article class="border rounded-lg bg-white/80 p-5 flex flex-col gap-4 shadow-sm">
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b pb-3">
                <div>
                  <h2 class="font-bold text-lg text-blue-900">Commande #<?= $commande['id'] ?></h2>
                  <p class="text-xs text-gray-500">Confirmée le <?= e($commande['date']) ?></p>
                </div>
                <div class="sm:text-right">
                  <p class="text-sm text-gray-600">
                    <?= $commande['count'] ?> article<?= $commande['count'] > 1 ? 's' : '' ?>
                  </p>
                  <p class="text-xl font-bold text-blue-800">
                    <?= number_format($commande['total'], 0, ',', ' ') ?> FCFA
                  </p>
                </div>
              </div>

              <div class="flex flex-col gap-3">
                <?php foreach ($commande['items'] as $item): ?>
                  <?php
                    $p   = $item['produit'];
                    $img = cart_img($p['image']);
                  ?>
                  <div class="flex items-center justify-between gap-4 text-sm">
                    <div class="flex items-center gap-3">
                      <img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>"
                           class="w-14 h-14 object-cover rounded border shrink-0">
                      <div>
                        <p class="font-semibold"><?= e($p['name']) ?></p>
                        <p class="text-gray-600">
                          <?= $item['qty'] ?> × <?= number_format($p['price'], 0, ',', ' ') ?> FCFA
                        </p>
                      </div>
                    </div>
                    <p class="font-semibold text-blue-900">
                      <?= number_format($item['sousTotal'], 0, ',', ' ') ?> FCFA
                    </p>
                  </div>
                <?php endforeach; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

  </main>

  <?php include __DIR__ . '/../components/footer.php'; ?>

</body>
</html>
