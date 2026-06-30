<?php
$clients = $contentRepo->getClients();
$title = t('page.clients');
$subtitle = t('clients.desc');
$eyebrow = t('clients.eyebrow');
require ROOT_PATH . '/views/partials/page-hero.php';
?>

<section class="bg-ink-950 py-12 border-b border-white/5">
  <div class="max-w-7xl mx-auto px-6 md:px-8">
    <div class="grid sm:grid-cols-3 gap-5 reveal">
      <div class="card rounded-2xl p-6 text-center">
        <p class="font-display text-3xl text-brass-400">11+</p>
        <p class="text-mist/45 text-xs uppercase tracking-wider mt-2"><?= e(t('clients.stat1')) ?></p>
      </div>
      <div class="card rounded-2xl p-6 text-center">
        <p class="font-display text-3xl text-brass-400">15+</p>
        <p class="text-mist/45 text-xs uppercase tracking-wider mt-2"><?= e(t('clients.stat2')) ?></p>
      </div>
      <div class="card rounded-2xl p-6 text-center">
        <p class="font-display text-3xl text-brass-400">16</p>
        <p class="text-mist/45 text-xs uppercase tracking-wider mt-2"><?= e(t('clients.stat3')) ?></p>
      </div>
    </div>
  </div>
</section>

<section class="bg-ink-950 py-20 md:py-28">
  <div class="max-w-7xl mx-auto px-6 md:px-8">
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php foreach ($clients as $client): ?>
      <div class="card reveal rounded-xl flex items-center gap-3 px-5 py-4">
        <div class="w-10 h-10 rounded-lg bg-brass-500/10 flex items-center justify-center shrink-0">
          <i data-lucide="building" class="w-5 h-5 text-brass-400"></i>
        </div>
        <p class="text-mist/70 text-sm leading-snug"><?= e($client) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="bg-ink-900 py-16 border-t border-white/5">
  <div class="max-w-5xl mx-auto px-6 md:px-8 text-center reveal">
    <p class="text-mist/50 mb-6"><?= e($lang === 'id' ? 'Bergabung dengan klien yang mempercayai kami' : 'Join clients who trust us') ?></p>
    <a href="<?= url('kontak') ?>" class="magnetic inline-flex items-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-7 py-3.5 rounded-full font-semibold">
      <?= e(t('nav.cta')) ?> <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
    </a>
  </div>
</section>
