<header id="navbar" class="sticky top-0 z-50 glass border-b border-white/5 transition-all">
  <nav class="max-w-7xl mx-auto px-6 md:px-8 flex items-center justify-between h-[72px]">
    <a href="<?= url('') ?>" class="flex items-center gap-3 group min-w-0">
      <?php
      $logoClass = 'w-11 h-11 md:w-12 md:h-12 transition-transform duration-300 group-hover:scale-[1.03]';
      $logoWrapperClass = 'rounded-full bg-white border border-white/10 shadow-sm p-1.5';
      $logoImgClass = 'block w-full h-auto object-contain';
      require ROOT_PATH . '/views/partials/logo.php';
      ?>
      <div class="leading-tight min-w-0 hidden sm:block">
        <p class="font-display font-semibold text-mist text-[0.95rem] md:text-base tracking-wide truncate"><?= e(config('name')) ?></p>
        <p class="text-[9px] tracking-[0.3em] text-brass-400 uppercase truncate"><?= e(config('tagline')) ?></p>
      </div>
    </a>

    <ul class="hidden lg:flex items-center gap-1 text-sm text-mist/80 font-medium">
      <?php foreach (nav_items() as $item): ?>
        <?php $active = is_active_page($item['slug'], $page); ?>
        <li>
          <a href="<?= url($item['path']) ?>"
            class="navlink px-3 py-2 rounded-lg transition-colors <?= $active ? 'text-brass-400 bg-white/5' : 'hover:text-mist hover:bg-white/[0.03]' ?>">
            <?= e(t($item['label'])) ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="flex items-center gap-2">
      <a href="?lang=<?= $lang === 'id' ? 'en' : 'id' ?>"
        title="Switch language"
        class="hidden sm:flex items-center gap-1.5 text-xs font-semibold text-mist/80 hover:text-brass-400 border border-white/10 hover:border-brass-400 rounded-full px-3 py-2 transition-colors">
        <i data-lucide="languages" class="w-4 h-4"></i>
        <span><?= $lang === 'id' ? 'EN' : 'ID' ?></span>
      </a>

      <button id="themeBtn" title="Switch theme" type="button"
        class="flex items-center justify-center w-9 h-9 text-mist/80 hover:text-brass-400 border border-white/10 hover:border-brass-400 rounded-full transition-colors">
        <i data-lucide="sun" class="w-4 h-4" id="themeIcon"></i>
      </button>

      <a href="<?= url('kontak') ?>"
        class="magnetic hidden lg:inline-flex items-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-5 py-2.5 rounded-full text-sm font-semibold">
        <?= e(t('nav.cta')) ?> <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
      </a>

      <button id="menuBtn" type="button" class="lg:hidden relative z-[60] text-mist w-10 h-10 flex items-center justify-center" aria-label="Menu">
        <i data-lucide="menu" class="w-7 h-7"></i>
      </button>
    </div>
  </nav>
</header>

<div id="mobileMenu" class="lg:hidden fixed inset-0 z-50 bg-ink-950 flex items-center justify-center">
  <ul class="flex flex-col items-center gap-5 text-2xl font-display text-mist">
    <?php foreach (nav_items() as $i => $item): ?>
      <?php $active = is_active_page($item['slug'], $page); ?>
      <li class="mlink" style="transition-delay: <?= $i * 0.05 ?>s">
        <a href="<?= url($item['path']) ?>"
          class="mlink-a <?= $active ? 'text-brass-400' : '' ?>">
          <?= e(t($item['label'])) ?>
        </a>
      </li>
    <?php endforeach; ?>
    <li class="mlink flex items-center gap-3 mt-4" style="transition-delay: .35s">
      <a href="?lang=<?= $lang === 'id' ? 'en' : 'id' ?>"
        class="flex items-center gap-1.5 text-sm font-sans font-semibold text-mist border border-white/15 rounded-full px-4 py-2.5">
        <i data-lucide="languages" class="w-4 h-4"></i> <?= $lang === 'id' ? 'EN' : 'ID' ?>
      </a>
      <a href="<?= url('kontak') ?>"
        class="inline-flex items-center gap-2 bg-brass-500 text-ink-950 px-6 py-3 rounded-full text-base font-sans font-semibold">
        <?= e(t('nav.cta')) ?> <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
      </a>
    </li>
  </ul>
</div>