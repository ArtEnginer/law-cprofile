<?php
$team = $contentRepo->getTeam($lang);
$title = t('page.team');
$subtitle = t('team.desc');
$eyebrow = t('team.eyebrow');
require ROOT_PATH . '/views/partials/page-hero.php';

$partners = array_filter($team, fn ($m) => !empty($m['featured']));
$support = array_filter($team, fn ($m) => empty($m['featured']));

$teamImg = static function (array $member): string {
    $src = $member['img'];
    return str_starts_with($src, 'http') ? $src : asset($src);
};
?>

<section class="bg-ink-950 py-20 md:py-28">
    <div class="max-w-7xl mx-auto px-6 md:px-8">

        <!-- PARTNERS -->
        <?php if ($partners): ?>
        <div class="grid sm:grid-cols-2 gap-5 mb-8">
            <?php foreach ($partners as $member): ?>
            <article class="team-card card reveal rounded-2xl overflow-hidden group flex flex-col">

                <!-- Foto -->
                <div class="w-full h-48 md:h-64 shrink-0 overflow-hidden">
                    <img
                        src="<?= e($teamImg($member)) ?>"
                        alt="<?= e($member['name']) ?>"
                        loading="lazy"
                        class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-700">
                </div>

                <!-- Konten -->
                <div class="p-4 md:p-6 flex flex-col justify-center min-w-0">
                    <h3 class="font-display text-base md:text-lg text-mist leading-tight">
                        <?= e($member['name']) ?>
                    </h3>

                    <p class="text-brass-400 text-[11px] md:text-xs uppercase tracking-wider mt-1">
                        <?= e($member['role']) ?>
                    </p>

                    <?php if (!empty($member['desc'])): ?>
                    <p class="text-mist/50 text-sm mt-3 leading-relaxed line-clamp-4">
                        <?= e($member['desc']) ?>
                    </p>
                    <?php endif; ?>
                </div>

            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- SUPPORT -->
        <?php if ($support): ?>
        <div class="grid sm:grid-cols-2 gap-5">
            <?php foreach ($support as $member): ?>
            <article class="team-card card reveal rounded-2xl overflow-hidden group flex flex-col">

                <!-- Foto -->
                <div class="w-full h-48 md:h-64 shrink-0 overflow-hidden">
                    <img
                        src="<?= e($teamImg($member)) ?>"
                        alt="<?= e($member['name']) ?>"
                        loading="lazy"
                        class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-700">
                </div>

                <!-- Konten -->
                <div class="p-4 md:p-6 flex flex-col justify-center min-w-0">
                    <h3 class="font-display text-base md:text-lg text-mist leading-tight">
                        <?= e($member['name']) ?>
                    </h3>

                    <p class="text-brass-400 text-[11px] md:text-xs uppercase tracking-wider mt-1">
                        <?= e($member['role']) ?>
                    </p>

                    <?php if (!empty($member['desc'])): ?>
                    <p class="text-mist/50 text-sm mt-3 leading-relaxed line-clamp-4">
                        <?= e($member['desc']) ?>
                    </p>
                    <?php endif; ?>
                </div>

            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</section>
<section class="bg-ink-900 py-16 border-t border-white/5">
  <div class="max-w-5xl mx-auto px-6 md:px-8 text-center reveal">
    <p class="text-mist/50 mb-6"><?= e($lang === 'id' ? 'Butuh pendampingan dari tim kami?' : 'Need support from our team?') ?></p>
    <a href="<?= url('kontak') ?>" class="magnetic inline-flex items-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-7 py-3.5 rounded-full font-semibold">
      <?= e(t('nav.cta')) ?> <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
    </a>
  </div>
</section>
