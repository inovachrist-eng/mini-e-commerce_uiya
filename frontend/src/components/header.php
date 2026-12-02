<?php
require_once __DIR__ . '/../includes/cart-gestion.php';
$nbPanier = cart_count();
$nbHistorique = count(historique_list());
?>
<header class="fixed z-99 top-4 w-full px-6 sm:px-8 md:px-12 lg:px-16">
  <div class="w-full flex items-center justify-between px-6 py-3 bg-white/60 backdrop-blur-2xl shadow-xl rounded-full">
    <a href="<?= e(page_url('index.php')) ?>" class="font-bold uppercase text-xl text-blue-950">Inova Ecommerce</a>

    <nav class="flex items-center gap-4 sm:gap-6 font-medium text-sm sm:text-base">
      <a class="inline-flex items-center gap-2 hover:text-blue-700 transition-colors" href="<?= e(page_url('panier.php')) ?>">
        <span class="underline">Panier</span>
        <span class="inline-flex items-center justify-center min-w-6 h-6 px-2 rounded-full bg-blue-600 text-white text-xs font-bold">
          <?= $nbPanier ?>
        </span>
      </a>

      <a class="inline-flex items-center gap-1 hover:text-blue-700 transition-colors underline" href="<?= e(page_url('historique.php')) ?>">
        Historique<?= $nbHistorique > 0 ? ' (' . $nbHistorique . ')' : '' ?>
      </a>
    </nav>
  </div>
</header>
