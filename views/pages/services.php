<?php
$services = $contentRepo->getServices($lang);
$title = t('page.services');
$subtitle = t('services.desc');
$eyebrow = t('services.eyebrow');
require ROOT_PATH . '/views/partials/page-hero.php';
?>

<section class="bg-ink-950 py-20 md:py-28 relative overflow-hidden">
  <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[700px] h-[700px] bg-brass-500/5 rounded-full blur-3xl pointer-events-none"></div>
  <div class="max-w-7xl mx-auto px-6 md:px-8 relative">
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($services as $i => $service): ?>
      <div class="card reveal rounded-2xl p-7" style="transition-delay: <?= min($i * 0.05, 0.3) ?>s">
        <div class="w-12 h-12 rounded-xl bg-brass-500/10 flex items-center justify-center mb-5">
          <i data-lucide="<?= e($service['icon']) ?>" class="w-6 h-6 text-brass-400"></i>
        </div>
        <p class="font-display font-semibold text-lg text-mist mb-2"><?= e($service['title']) ?></p>
        <p class="text-mist/45 text-sm leading-relaxed"><?= e($service['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="bg-ink-900 py-16 border-t border-white/5">
  <div class="max-w-7xl mx-auto px-6 md:px-8 flex flex-col md:flex-row items-center justify-between gap-6 reveal">
    <div>
      <p class="text-mist/50 text-sm mb-1"><?= e($lang === 'id' ? 'Ingin tahu lebih detail?' : 'Want to know more?') ?></p>
      <p class="font-display text-xl text-mist"><?= e($lang === 'id' ? 'Lihat wilayah kompetensi praktik kami' : 'View our practice area expertise') ?></p>
    </div>
    <div class="flex flex-wrap gap-3">
      <a href="<?= url('kompetensi') ?>" class="magnetic inline-flex items-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-6 py-3 rounded-full font-semibold text-sm">
        <?= e(t('services.cta')) ?> <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </a>
      <a href="<?= url('honorarium') ?>" class="magnetic theme-btn-outline inline-flex items-center gap-2 border px-6 py-3 rounded-full font-semibold text-sm">
        <?= e(t('nav.fees')) ?> <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </a>
    </div>
  </div>
</section>
