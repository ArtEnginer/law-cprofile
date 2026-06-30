<?php
// Halaman 404 — tanpa page-hero agar judul tidak duplikat
?>
<section class="bg-ink-950 py-28 md:py-36 relative overflow-hidden">
  <div class="mesh mesh-subtle"></div>
  <div class="theme-vignette"></div>
  <div class="relative max-w-xl mx-auto px-6 text-center reveal show">
    <p class="font-display text-8xl md:text-9xl text-brass-400/25 mb-4">404</p>
    <h1 class="font-display text-2xl md:text-3xl text-mist mb-3"><?= e(t('404.title')) ?></h1>
    <p class="text-mist/55 mb-10"><?= e(t('404.desc')) ?></p>
    <a href="<?= url('') ?>" class="magnetic inline-flex items-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-7 py-3.5 rounded-full font-semibold">
      <?= e(t('404.btn')) ?> <i data-lucide="arrow-left" class="w-4 h-4"></i>
    </a>
  </div>
</section>
