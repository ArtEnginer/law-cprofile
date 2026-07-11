<?php
$marqueeItems = $contentRepo->getMarquee($lang);
?>
<section class="hero-home relative bg-ink-950 overflow-hidden min-h-[92vh] flex items-center justify-center">
  <div class="hero-bg" aria-hidden="true" style="background-image: url('<?= e(asset('images/hero/hero-law-bg-2.jpeg')) ?>')"></div>
  <div class="hero-bg-overlay" aria-hidden="true"></div>
  <div class="mesh"></div>
  <div class="noise"></div>
  <div class="theme-vignette"></div>
  <div class="hero-grid-lines" aria-hidden="true"></div>
  <div class="hero-glow" aria-hidden="true"></div>

  <div class="relative max-w-4xl mx-auto px-6 md:px-8 py-20 md:py-28 w-full text-center">
    <div class="flex items-center justify-center gap-3 mb-8 reveal">
      <span class="h-px w-12 bg-gradient-to-r from-transparent to-brass-400/80"></span>
      <span class="relative flex h-2 w-2">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-jade-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 bg-jade-400"></span>
      </span>
      <span class="text-brass-400 text-xs tracking-[0.35em] uppercase font-medium"><?= e(t('hero.eyebrow')) ?></span>
      <span class="relative flex h-2 w-2">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-jade-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 bg-jade-400"></span>
      </span>
      <span class="h-px w-12 bg-gradient-to-l from-transparent to-brass-400/80"></span>
    </div>

    <h1 class="font-display font-semibold text-[2.5rem] sm:text-5xl md:text-6xl lg:text-7xl text-mist leading-[1.08] mb-7 reveal">
      <?= e(t('hero.title1')) ?>
      <span class="block italic font-normal bg-gradient-to-r from-brass-300 via-brass-400 to-jade-400 bg-clip-text text-transparent glow-text mt-1">
        <?= e(t('hero.title2')) ?><span class="text-brass-400 blink-cursor">.</span>
      </span>
    </h1>

    <p class="text-mist/55 text-base md:text-lg leading-relaxed mb-10 max-w-2xl mx-auto reveal"><?= e(t('hero.desc')) ?></p>

    <div class="flex flex-wrap items-center justify-center gap-4 mb-14 reveal">
      <a href="<?= url('kontak') ?>" class="magnetic inline-flex items-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-8 py-4 rounded-full font-semibold text-sm md:text-base">
        <?= e(t('hero.cta1')) ?> <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </a>
      <a href="<?= url('layanan') ?>" class="magnetic theme-btn-outline inline-flex items-center gap-2 border px-8 py-4 rounded-full font-semibold text-sm md:text-base">
        <i data-lucide="briefcase" class="w-4 h-4"></i> <?= e(t('hero.cta2')) ?>
      </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 max-w-3xl mx-auto reveal">
      <?php
      $stats = [
          ['target' => 2018, 'label' => t('hero.stat1'), 'suffix' => ''],
          ['target' => 15, 'label' => t('hero.stat2'), 'suffix' => '+'],
          ['target' => 11, 'label' => t('hero.stat3'), 'suffix' => '+'],
          ['target' => 16, 'label' => t('hero.stat4'), 'suffix' => ''],
      ];
      foreach ($stats as $stat):
      ?>
      <div class="hero-stat-pill glass border border-white/10 rounded-2xl px-4 py-5 md:px-5 md:py-6">
        <p class="font-display text-2xl md:text-3xl text-brass-400">
          <span class="counter" data-target="<?= (int) $stat['target'] ?>">0</span><?= e($stat['suffix']) ?>
        </p>
        <p class="text-mist/45 text-[10px] md:text-xs uppercase tracking-wider mt-1.5 leading-snug"><?= e($stat['label']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="flex flex-wrap items-center justify-center gap-4 md:gap-6 mt-8 reveal">
      <div class="hero-badge glass border border-white/10 rounded-full px-5 py-2.5 inline-flex items-center gap-2.5">
        <i data-lucide="shield-check" class="w-4 h-4 text-jade-400 shrink-0"></i>
        <span class="text-sm text-mist/70">98%<span class="text-brass-400"><?= e(t('hero.badge1b')) ?></span></span>
        <span class="text-mist/40 text-xs hidden sm:inline">· <?= e(t('hero.badge1')) ?></span>
      </div>
      <div class="hero-badge glass border border-white/10 rounded-full px-5 py-2.5 inline-flex items-center gap-2.5">
        <i data-lucide="briefcase" class="w-4 h-4 text-brass-400 shrink-0"></i>
        <span class="text-sm text-mist/70">16<span class="text-brass-400"><?= e(t('hero.badge2b')) ?></span></span>
        <span class="text-mist/40 text-xs hidden sm:inline">· <?= e(t('hero.badge2')) ?></span>
      </div>
    </div>
  </div>
</section>

<div class="bg-ink-900 border-y border-white/5 py-3 overflow-hidden">
  <div class="flex whitespace-nowrap marquee-track w-max">
    <?php for ($g = 0; $g < 2; $g++): ?>
    <div class="flex items-center gap-10 px-5" <?= $g === 1 ? 'aria-hidden="true"' : '' ?>>
      <?php foreach ($marqueeItems as $item): ?>
        <span class="text-mist/30 text-xs tracking-[0.3em] uppercase"><?= e($item) ?></span>
        <span class="text-brass-500">✦</span>
      <?php endforeach; ?>
    </div>
    <?php endfor; ?>
  </div>
</div>

<section class="bg-ink-900 py-24 md:py-28">
  <div class="max-w-7xl mx-auto px-6 md:px-8">
    <div class="text-center max-w-2xl mx-auto mb-14 reveal">
      <h2 class="font-display font-semibold text-3xl md:text-4xl text-mist mb-4"><?= e(t('home.explore.title')) ?></h2>
      <p class="text-mist/50"><?= e(t('home.explore.desc')) ?></p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <?php
      $exploreCards = [
          ['path' => 'tentang', 'icon' => 'building', 'title' => t('home.explore.about'), 'desc' => t('home.explore.about.desc')],
          ['path' => 'layanan', 'icon' => 'scale', 'title' => t('home.explore.services'), 'desc' => t('home.explore.services.desc')],
          ['path' => 'tim', 'icon' => 'users', 'title' => t('home.explore.team'), 'desc' => t('home.explore.team.desc')],
          ['path' => 'kontak', 'icon' => 'message-square', 'title' => t('home.explore.contact'), 'desc' => t('home.explore.contact.desc')],
      ];
      foreach ($exploreCards as $card):
      ?>
      <a href="<?= url($card['path']) ?>" class="card group rounded-2xl p-7 reveal block">
        <div class="w-12 h-12 rounded-xl bg-brass-500/10 flex items-center justify-center mb-5 group-hover:bg-brass-500/20 transition-colors">
          <i data-lucide="<?= e($card['icon']) ?>" class="w-6 h-6 text-brass-400"></i>
        </div>
        <p class="font-display font-semibold text-lg text-mist mb-2 group-hover:text-brass-300 transition-colors"><?= e($card['title']) ?></p>
        <p class="text-mist/45 text-sm leading-relaxed mb-4"><?= e($card['desc']) ?></p>
        <span class="inline-flex items-center gap-1 text-brass-400 text-sm font-medium">
          <?= e($lang === 'id' ? 'Selengkapnya' : 'Learn more') ?>
          <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="bg-ink-950 py-20 border-t border-white/5">
  <div class="max-w-5xl mx-auto px-6 md:px-8 text-center reveal">
    <div class="card rounded-3xl p-10 md:p-14 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-brass-500/10 via-transparent to-jade-500/10"></div>
      <div class="relative">
        <h2 class="font-display font-semibold text-2xl md:text-4xl text-mist mb-4"><?= e(t('home.cta.title')) ?></h2>
        <p class="text-mist/55 mb-8 max-w-xl mx-auto"><?= e(t('home.cta.desc')) ?></p>
        <a href="<?= url('kontak') ?>" class="magnetic inline-flex items-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-8 py-3.5 rounded-full font-semibold">
          <?= e(t('home.cta.btn')) ?> <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
        </a>
      </div>
    </div>
  </div>
</section>
