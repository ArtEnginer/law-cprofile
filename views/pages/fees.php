<?php
$topics = $contentRepo->getTopics($lang);
$title = t('page.fees');
$subtitle = t('fee.desc');
$eyebrow = t('fee.eyebrow');
require ROOT_PATH . '/views/partials/page-hero.php';
?>

<section class="bg-ink-950 py-20 md:py-28">
  <div class="max-w-5xl mx-auto px-6 md:px-8">
    <div class="grid sm:grid-cols-3 gap-5 mb-12">
      <?php
      $feeCards = [
          ['icon' => 'badge-dollar-sign', 'title' => t('fee.card1.title'), 'desc' => t('fee.card1.desc')],
          ['icon' => 'clock', 'title' => t('fee.card2.title'), 'desc' => t('fee.card2.desc')],
          ['icon' => 'shuffle', 'title' => t('fee.card3.title'), 'desc' => t('fee.card3.desc')],
      ];
      foreach ($feeCards as $card):
      ?>
      <div class="card reveal rounded-2xl p-7 text-center">
        <i data-lucide="<?= e($card['icon']) ?>" class="w-7 h-7 text-brass-400 mb-3 mx-auto"></i>
        <p class="font-semibold text-mist"><?= e($card['title']) ?></p>
        <p class="text-sm text-mist/50 mt-2 leading-relaxed"><?= e($card['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="card rounded-3xl p-8 md:p-10 reveal">
      <div class="flex items-start gap-4">
        <div class="w-11 h-11 shrink-0 rounded-xl bg-jade-500/10 flex items-center justify-center">
          <i data-lucide="info" class="w-5 h-5 text-jade-400"></i>
        </div>
        <div>
          <p class="font-display text-xl text-mist mb-2"><?= e($lang === 'id' ? 'Catatan Penting' : 'Important Note') ?></p>
          <p class="text-mist/55 leading-relaxed"><?= e(t('fee.note')) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-ink-900 py-16 border-t border-white/5">
  <div class="max-w-5xl mx-auto px-6 md:px-8 text-center reveal">
    <p class="text-mist/50 mb-6"><?= e($lang === 'id' ? 'Diskusikan kebutuhan dan estimasi biaya kasus Anda' : 'Discuss your needs and case fee estimates') ?></p>
    <a href="<?= url('kontak') ?>" class="magnetic inline-flex items-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-7 py-3.5 rounded-full font-semibold">
      <?= e(t('nav.cta')) ?> <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
    </a>
  </div>
</section>
