<?php
$title = t('page.about');
$subtitle = t('about.p1');
$eyebrow = t('about.eyebrow');
require ROOT_PATH . '/views/partials/page-hero.php';
?>

<section class="bg-ink-950 py-20 md:py-28">
  <div class="max-w-7xl mx-auto px-6 md:px-8 grid md:grid-cols-2 gap-14 items-center">
    <div class="reveal-l relative order-2 md:order-1">
      <div class="relative rounded-3xl overflow-hidden border border-white/10">
        <img src="https://images.unsplash.com/photo-1505664194779-8beaceb93744?q=80&w=1200&auto=format&fit=crop"
             class="w-full h-[420px] md:h-[480px] object-cover" alt="<?= e(config('name')) ?>">
        <div class="theme-img-fade-soft"></div>
      </div>
      <div class="absolute -bottom-8 -right-4 md:-right-6 glass border border-white/10 p-6 rounded-2xl shadow-2xl max-w-[240px] hidden sm:block">
        <p class="font-display italic text-brass-400 text-lg leading-tight"><?= e(t('about.quote')) ?></p>
      </div>
    </div>

    <div class="reveal-r order-1 md:order-2">
      <h2 class="font-display font-semibold text-2xl md:text-4xl text-mist mb-6 leading-tight"><?= e(t('about.title')) ?></h2>
      <p class="text-mist/55 leading-relaxed mb-4"><?= e(t('about.p1')) ?></p>
      <p class="text-mist/55 leading-relaxed mb-10"><?= e(t('about.p2')) ?></p>

      <div class="grid sm:grid-cols-3 gap-4">
        <?php
        $features = [
            ['icon' => 'shield-check', 'text' => t('about.f1')],
            ['icon' => 'scale', 'text' => t('about.f2')],
            ['icon' => 'gem', 'text' => t('about.f3')],
        ];
        foreach ($features as $feature):
        ?>
        <div class="card rounded-2xl p-5">
          <i data-lucide="<?= e($feature['icon']) ?>" class="w-6 h-6 text-brass-400 mb-3"></i>
          <p class="font-semibold text-mist text-sm leading-snug"><?= e($feature['text']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="bg-ink-900 py-20 border-t border-white/5">
  <div class="max-w-7xl mx-auto px-6 md:px-8">
    <div class="card rounded-3xl p-8 md:p-12 grid md:grid-cols-[1fr_1.2fr] gap-8 items-center reveal">
      <div>
        <p class="text-brass-400 text-xs tracking-[0.3em] uppercase font-semibold mb-3"><?= e(t('about.mission.title')) ?></p>
        <h3 class="font-display text-2xl md:text-3xl text-mist leading-tight"><?= e(t('about.mission.desc')) ?></h3>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div class="rounded-2xl bg-white/5 border border-white/10 p-5 text-center">
          <p class="font-display text-3xl text-brass-400">2009</p>
          <p class="text-mist/45 text-xs uppercase tracking-wider mt-1"><?= e(t('hero.stat1')) ?></p>
        </div>
        <div class="rounded-2xl bg-white/5 border border-white/10 p-5 text-center">
          <p class="font-display text-3xl text-brass-400">15+</p>
          <p class="text-mist/45 text-xs uppercase tracking-wider mt-1"><?= e(t('hero.stat2')) ?></p>
        </div>
        <div class="rounded-2xl bg-white/5 border border-white/10 p-5 text-center">
          <p class="font-display text-3xl text-brass-400">16</p>
          <p class="text-mist/45 text-xs uppercase tracking-wider mt-1"><?= e(t('hero.stat4')) ?></p>
        </div>
        <div class="rounded-2xl bg-white/5 border border-white/10 p-5 text-center">
          <p class="font-display text-3xl text-brass-400">98%</p>
          <p class="text-mist/45 text-xs uppercase tracking-wider mt-1"><?= e(t('hero.badge1')) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-ink-950 py-16 border-t border-white/5">
  <div class="max-w-7xl mx-auto px-6 md:px-8 flex flex-col sm:flex-row items-center justify-between gap-6 reveal">
    <p class="text-mist/50"><?= e($lang === 'id' ? 'Pelajari layanan dan honorarium kami' : 'Explore our services and fee structure') ?></p>
    <div class="flex flex-wrap gap-3">
      <a href="<?= url('layanan') ?>" class="magnetic theme-btn-outline inline-flex items-center gap-2 border px-6 py-3 rounded-full font-semibold text-sm">
        <?= e(t('nav.services')) ?> <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </a>
      <a href="<?= url('honorarium') ?>" class="magnetic inline-flex items-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-6 py-3 rounded-full font-semibold text-sm">
        <?= e(t('nav.fees')) ?> <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </a>
    </div>
  </div>
</section>
