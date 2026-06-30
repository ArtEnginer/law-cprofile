<?php
/** @var string $title */
/** @var string|null $subtitle */
/** @var string|null $eyebrow */
/** @var string $page */
?>
<section class="page-hero relative bg-ink-950 overflow-hidden border-b border-white/5">
  <div class="mesh mesh-subtle"></div>
  <div class="noise"></div>
  <div class="theme-vignette"></div>

  <div class="relative max-w-7xl mx-auto px-6 md:px-8 py-14 md:py-20">
    <nav class="flex items-center gap-2 text-xs text-mist/40 mb-8 reveal show" aria-label="Breadcrumb">
      <a href="<?= url('') ?>" class="hover:text-brass-400 transition-colors"><?= e(t('breadcrumb.home')) ?></a>
      <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
      <span class="text-mist/70"><?= e($title) ?></span>
    </nav>

    <?php if (!empty($eyebrow)): ?>
      <div class="flex items-center gap-3 mb-4 reveal show">
        <span class="h-px w-10 bg-gradient-to-r from-brass-400 to-transparent"></span>
        <span class="text-brass-400 text-xs tracking-[0.3em] uppercase font-semibold"><?= e($eyebrow) ?></span>
      </div>
    <?php endif; ?>

    <h1 class="font-display font-semibold text-3xl md:text-5xl lg:text-[3.25rem] text-mist leading-tight max-w-3xl reveal show">
      <?= e($title) ?>
    </h1>

    <?php if (!empty($subtitle)): ?>
      <p class="text-mist/55 text-base md:text-lg leading-relaxed mt-5 max-w-2xl reveal show">
        <?= e($subtitle) ?>
      </p>
    <?php endif; ?>
  </div>
</section>
