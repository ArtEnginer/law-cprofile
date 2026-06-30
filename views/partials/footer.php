<footer class="bg-ink-950 border-t border-white/5 pt-16 pb-8">
  <div class="max-w-7xl mx-auto px-6 md:px-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-10">
    <div>
      <div class="flex items-center gap-3 mb-4">
        <div class="w-10 h-10 rounded-full border border-brass-400 flex items-center justify-center">
          <span class="font-display text-brass-400">AS</span>
        </div>
        <p class="font-display text-mist text-lg"><?= e(config('name')) ?></p>
      </div>
      <p class="text-mist/40 text-sm leading-relaxed"><?= e(t('footer.about')) ?></p>
    </div>
    <div>
      <p class="text-brass-400 text-xs uppercase tracking-wider mb-4"><?= e(t('footer.navTitle')) ?></p>
      <ul class="space-y-2 text-sm text-mist/50">
        <?php foreach (nav_items() as $item): ?>
          <?php if ($item['slug'] === 'home') continue; ?>
          <li>
            <a href="<?= url($item['path']) ?>" class="hover:text-brass-400 transition-colors">
              <?= e(t($item['label'])) ?>
            </a>
          </li>
        <?php endforeach; ?>
        <li>
          <a href="<?= url('honorarium') ?>" class="hover:text-brass-400 transition-colors">
            <?= e(t('nav.fees')) ?>
          </a>
        </li>
      </ul>
    </div>
    <div>
      <p class="text-brass-400 text-xs uppercase tracking-wider mb-4"><?= e(t('footer.servicesTitle')) ?></p>
      <ul class="space-y-2 text-sm text-mist/50">
        <li><?= e(t('footer.s1')) ?></li>
        <li><?= e(t('footer.s2')) ?></li>
        <li><?= e(t('footer.s3')) ?></li>
        <li><?= e(t('footer.s4')) ?></li>
      </ul>
    </div>
    <div>
      <p class="text-brass-400 text-xs uppercase tracking-wider mb-4"><?= e(t('footer.contactTitle')) ?></p>
      <ul class="space-y-2 text-sm text-mist/50">
        <li><?= e(config('contact.address_short')) ?></li>
        <li><?= e(config('contact.phone')) ?></li>
        <li><?= e(config('contact.website')) ?></li>
      </ul>
    </div>
  </div>
  <div class="max-w-7xl mx-auto px-6 md:px-8 mt-12 pt-6 border-t border-white/5 flex flex-col sm:flex-row justify-between items-center gap-3">
    <p class="text-mist/30 text-xs">© <?= date('Y') ?> <?= e(config('name')) ?>. <?= e(t('footer.rights')) ?></p>
    <p class="text-mist/30 text-xs"><?= e(t('footer.tagline')) ?></p>
  </div>
</footer>
