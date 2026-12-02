<?php
require_once __DIR__ . '/../includes/cart-gestion.php';

// Traitement des boutons "Ajouter au panier", "+" et "-"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $catId  = (int) ($_POST['cat_id'] ?? 0);
    $prodId = (int) ($_POST['prod_id'] ?? 0);

    if ($action === 'add') {
        cart_add($catId, $prodId, 1);
    } elseif ($action === 'minus') {
        $actuel = cart_qty($catId, $prodId);
        cart_update($catId, $prodId, $actuel - 1);
    }

    // Redirection vers le produit modifié (évite de renvoyer le formulaire si on actualise)
    header('Location: ' . page_url('index.php') . '#prod-' . $catId . '-' . $prodId);
    exit;
}

$categories = cart_catalogue();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil</title>
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
</head>

<body class="min-h-screen w-full bg-blue-950/10 flex flex-col">

  <?php include __DIR__ . '/../components/header.php'; ?>

  <main class="min-h-screen w-full border-black pt-24 pb-8 px-4 sm:px-8 md:px-12 lg:px-16 flex flex-col gap-3">

    <section class="w-full min-h-[80vh] lg:h-[80vh] border rounded-xl flex flex-col lg:flex-row gap-3 p-4">

      <div class="w-full bg-blue-700/20 flex flex-col justify-center shadow lg:w-[70%] lg:flex-none border rounded-md space-y-4 p-4">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight uppercase">Inova Ecommerce</h1>
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-medium">Toujours disponible pour vous</h2>
        <p class="text-sm sm:text-base">Parcours notre catalogue, ajoute tes articles préférés à ton panier, puis envoie-nous ta commande sur WhatsApp : nous confirmons la disponibilité, le prix total et la livraison en quelques minutes.</p>
        <ul class="space-y-1 text-sm sm:text-base">
          <li>✓ Commande simple et rapide via WhatsApp</li>
          <li>✓ Paiement à la livraison</li>
          <li>✓ Livraison suivie dans toute la ville</li>
        </ul>

        <a href="#product"
          class="inline-flex w-fit items-center justify-center rounded-md bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:ring-offset-2">
          Commandez maintenant
        </a>
      </div>

      <div class="w-full lg:flex-1 rounded-md overflow-hidden shadow-xl">
        <img class="h-full w-full object-cover rounded-md hover:scale-105 duration-300"
          src="<?= e(asset_url('public/image/home1.jpeg')) ?>" alt="Inova Ecommerce">
      </div>

    </section>

    <section id="product" class="w-full flex flex-col min-h-screen border rounded-xl bg-white/40 p-4 gap-4">
      <div class="w-full py-4 px-6 border rounded-md bg-white/60">
        <h2 class="font-bold text-3xl uppercase text-blue-800 text-center">Nos Produits</h2>
      </div>

      <?php foreach ($categories as $cat): ?>
        <section class="mb-10">
          <h3 class="text-2xl font-bold mb-4 text-blue-950"><?= e($cat['name']) ?></h3>

          <div class="flex flex-row gap-3 overflow-x-auto pb-2">
            <?php foreach ($cat['contenue'] as $p): ?>
              <?php
                $img = cart_img($p['image']);
                $qty = cart_qty($cat['id'], $p['id']);
              ?>

              <div id="prod-<?= $cat['id'] ?>-<?= $p['id'] ?>"
                   class="w-75 border rounded-lg bg-white/80 p-4 shrink-0 flex flex-col gap-2 shadow-sm scroll-mt-28">
                <img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>"
                     class="w-full aspect-square object-cover rounded">
                <h4 class="font-semibold mt-1 text-base"><?= e($p['name']) ?></h4>
                <p class="font-bold text-blue-700"><?= number_format($p['price'], 0, ',', ' ') ?> FCFA</p>
                <p class="text-sm text-gray-600"><?= e($p['desciption']) ?></p>

                <?php if ($qty === 0): ?>
                  <form method="POST" action="<?= e(page_url('index.php')) ?>" class="mt-auto pt-3">
                    <input type="hidden" name="cat_id" value="<?= $cat['id'] ?>">
                    <input type="hidden" name="prod_id" value="<?= $p['id'] ?>">
                    <button type="submit" name="action" value="add"
                            class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 cursor-pointer">
                      Ajouter au panier
                    </button>
                  </form>
                <?php else: ?>
                  <form method="POST" action="<?= e(page_url('index.php')) ?>" class="mt-auto pt-3 flex items-center justify-between gap-2">
                    <input type="hidden" name="cat_id" value="<?= $cat['id'] ?>">
                    <input type="hidden" name="prod_id" value="<?= $p['id'] ?>">

                    <button type="submit" name="action" value="minus"
                            class="w-10 h-10 rounded-md bg-red-600 text-white font-bold text-lg hover:bg-red-700 cursor-pointer">
                      -
                    </button>

                    <span class="flex-1 text-center font-bold text-base bg-blue-50 border rounded-md py-1.5">
                      <?= $qty ?>
                    </span>

                    <button type="submit" name="action" value="add"
                            class="w-10 h-10 rounded-md bg-blue-600 text-white font-bold text-lg hover:bg-blue-700 cursor-pointer">
                      +
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endforeach; ?>

    </section>

  </main>

  <?php include __DIR__ . '/../components/footer.php'; ?>

</body>
</html>
