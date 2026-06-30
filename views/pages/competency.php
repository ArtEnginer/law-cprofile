<?php
$competencies = $contentRepo->getCompetencies($lang);
$competencyKeys = array_keys($competencies);
$firstKey = $competencyKeys[0] ?? '';
$title = t('page.competency');
$subtitle = t('competency.desc');
$eyebrow = t('competency.eyebrow');
require ROOT_PATH . '/views/partials/page-hero.php';
?>


<style>
/* Perbaikan card agar pseudo-element tidak menghalangi klik */
.card {
    position: relative;
    overflow: hidden;
}

.card::before {
    content: '';
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 0;
}

.card > * {
    position: relative;
    z-index: 1;
}
</style>

<section class="bg-ink-950 py-20 md:py-28 relative overflow-hidden">

    <!-- Background Blur -->
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-jade-500/10 rounded-full blur-3xl pointer-events-none z-0"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-8 relative z-10">

        <!-- ================= MOBILE ACCORDION ================= -->
        <div class="block lg:hidden space-y-3">

            <?php foreach ($competencyKeys as $index => $key): ?>
            <div class="accordion-item card rounded-2xl border border-white/10">

                <button
                    type="button"
                    class="accordion-btn w-full px-5 py-4 flex items-center justify-between text-left">

                    <span class="font-medium text-mist">
                        <?= e($key) ?>
                    </span>

                    <span class="accordion-icon text-xl text-brass-500">
                        <?= $index === 0 ? '−' : '+' ?>
                    </span>

                </button>

                <div class="accordion-content <?= $index === 0 ? '' : 'hidden' ?>">
                    <div class="px-5 pb-5 text-mist/70 leading-relaxed">
                        <?= nl2br(e($competencies[$key])) ?>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>

        </div>

        <!-- ================= DESKTOP 2 KOLOM ================= -->
        <div class="hidden lg:grid lg:grid-cols-12 gap-8">

            <!-- KOLOM KIRI -->
            <div class="lg:col-span-4">

                <div class="card rounded-3xl p-6">

                    <h3 class="font-display text-xl font-semibold text-mist mb-6">
                        Daftar Kompetensi
                    </h3>

                    <div id="tabBar" class="flex flex-col gap-3">

                        <?php foreach ($competencyKeys as $idx => $key): ?>
                        <button
                            type="button"
                            data-key="<?= e($key) ?>"
                            class="tab-btn text-left w-full px-5 py-4 rounded-xl border transition-all duration-300
                            <?= $idx === 0
                                ? 'bg-brass-500 text-ink-950 border-brass-500'
                                : 'border-white/10 text-mist hover:border-brass-400 hover:bg-white/5' ?>">

                            <?= e($key) ?>

                        </button>
                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

            <!-- KOLOM KANAN -->
            <div class="lg:col-span-8">

                <div id="tabContent" class="card rounded-3xl p-8 md:p-10 min-h-[350px]">

                    <?php if ($firstKey): ?>

                    <h2 class="font-display text-3xl font-semibold text-mist mb-4">
                        <?= e($firstKey) ?>
                    </h2>

                    <div class="w-20 h-1 bg-brass-500 rounded-full mb-6"></div>

                    <div class="text-mist/70 leading-relaxed text-lg">
                        <?= nl2br(e($competencies[$firstKey])) ?>
                    </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <script type="application/json" id="competencyData">
<?= json_encode($competencies, JSON_UNESCAPED_UNICODE) ?>
        </script>

    </div>

</section>

<section class="bg-ink-900 py-16 border-t border-white/5">

    <div class="max-w-7xl mx-auto px-6 md:px-8 text-center">

        <a href="<?= url('layanan') ?>"
           class="inline-flex items-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-7 py-3.5 rounded-full font-semibold">

            <?= e(t('competency.cta')) ?>

            <i data-lucide="arrow-right" class="w-4 h-4"></i>

        </a>

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function() {

    /* ================= DESKTOP TAB ================= */

    const dataElement = document.getElementById('competencyData');
    const tabContent = document.getElementById('tabContent');

    if (dataElement && tabContent) {

        const data = JSON.parse(dataElement.textContent);

        document.querySelectorAll('.tab-btn').forEach(button => {

            button.addEventListener('click', function() {

                const key = this.dataset.key;

                document.querySelectorAll('.tab-btn').forEach(btn => {

                    btn.classList.remove(
                        'bg-brass-500',
                        'text-ink-950',
                        'border-brass-500'
                    );

                    btn.classList.add(
                        'border-white/10',
                        'text-mist'
                    );

                });

                this.classList.remove(
                    'border-white/10',
                    'text-mist'
                );

                this.classList.add(
                    'bg-brass-500',
                    'text-ink-950',
                    'border-brass-500'
                );

                tabContent.innerHTML = `
                    <h2 class="font-display text-3xl font-semibold text-mist mb-4">
                        ${key}
                    </h2>

                    <div class="w-20 h-1 bg-brass-500 rounded-full mb-6"></div>

                    <div class="text-mist/70 leading-relaxed text-lg">
                        ${data[key] || ''}
                    </div>
                `;
            });

        });
    }

    /* ================= MOBILE ACCORDION ================= */

    const accordionItems = document.querySelectorAll('.accordion-item');

    accordionItems.forEach(item => {

        const button = item.querySelector('.accordion-btn');
        const content = item.querySelector('.accordion-content');
        const icon = item.querySelector('.accordion-icon');

        button.addEventListener('click', () => {

            accordionItems.forEach(other => {

                if (other !== item) {

                    other.querySelector('.accordion-content')
                         .classList.add('hidden');

                    other.querySelector('.accordion-icon')
                         .textContent = '+';

                }

            });

            content.classList.toggle('hidden');

            icon.textContent =
                content.classList.contains('hidden')
                ? '+'
                : '−';

        });

    });

});
</script>
```

