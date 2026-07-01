<?php
$currentLang = $lang ?? current_lang();
$topics = $contentRepo->getTopics($currentLang);
$formError = $_GET['error'] ?? null;
$oldInput = $_SESSION['contact_form'] ?? [];
unset($_SESSION['contact_form']);
$title = t('page.contact');
$subtitle = t('contact.desc');
$eyebrow = t('contact.eyebrow');
require ROOT_PATH . '/views/partials/page-hero.php';
?>

<section class="bg-ink-950 py-20 md:py-28 relative overflow-hidden">

    <!-- Background Blur -->
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-jade-500/10 rounded-full blur-3xl pointer-events-none z-0"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-8 grid lg:grid-cols-5 gap-10 relative z-10">

        <!-- Contact Info -->
        <div class="lg:col-span-2 reveal-l relative z-20">
            <div class="space-y-4">

                <div class="card relative rounded-2xl flex gap-4 items-start p-5">
                    <div class="w-11 h-11 shrink-0 rounded-xl bg-brass-500/10 flex items-center justify-center">
                        <i data-lucide="map-pin" class="w-5 h-5 text-brass-400"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-mist text-sm"><?= e(t('contact.addrLabel')) ?></p>
                        <p class="text-sm text-mist/50 mt-1 leading-relaxed">
                            <?= e(config('contact.address')) ?>
                        </p>
                    </div>
                </div>

                <div class="card relative rounded-2xl flex gap-4 items-start p-5">
                    <div class="w-11 h-11 shrink-0 rounded-xl bg-brass-500/10 flex items-center justify-center">
                        <i data-lucide="phone" class="w-5 h-5 text-brass-400"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-mist text-sm"><?= e(t('contact.phoneLabel')) ?></p>
                        <p class="text-sm text-mist/50 mt-1">
                            <?= e(config('contact.phone')) ?> · <?= e(config('contact.whatsapp')) ?>
                        </p>
                    </div>
                </div>

                <div class="card relative rounded-2xl flex gap-4 items-start p-5">
                    <div class="w-11 h-11 shrink-0 rounded-xl bg-brass-500/10 flex items-center justify-center">
                        <i data-lucide="mail" class="w-5 h-5 text-brass-400"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-mist text-sm"><?= e(t('contact.emailLabel')) ?></p>
                        <p class="text-sm text-mist/50 mt-1">
                            <?= e(config('contact.email')) ?>
                        </p>
                    </div>
                </div>

                <div class="card relative rounded-2xl flex gap-4 items-start p-5">
                    <div class="w-11 h-11 shrink-0 rounded-xl bg-brass-500/10 flex items-center justify-center">
                        <i data-lucide="clock" class="w-5 h-5 text-brass-400"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-mist text-sm"><?= e(t('contact.hoursLabel')) ?></p>
                        <p class="text-sm text-mist/50 mt-1">
                            <?= e(config('contact.hours')) ?>
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <div class="lg:col-span-3 relative z-50 rounded-3xl p-8 md:p-10 reveal-r card">

            <form action="<?= url('kontak') ?>" method="post" class="grid sm:grid-cols-2 gap-5" id="contactForm">
                <?= csrf_field() ?>

                <div>
                    <label for="fName" class="text-mist/60 text-xs uppercase tracking-wider font-medium">
                        <?= e(t('form.name')) ?>
                    </label>
                    <input
                        id="fName"
                        name="name"
                        type="text"
                        required
                        value="<?= e($oldInput['name'] ?? '') ?>"
                        class="theme-input relative z-[9999] mt-2 w-full border border-white/10 bg-white/5 text-white rounded-xl px-4 py-3 text-sm"
                        placeholder="<?= e(t('form.placeholder.name')) ?>">
                </div>

                <div>
                    <label for="fWhatsapp" class="text-mist/60 text-xs uppercase tracking-wider font-medium">
                        <?= e(t('form.whatsapp')) ?>
                    </label>
                    <input
                        id="fWhatsapp"
                        name="whatsapp"
                        type="text"
                        required
                        value="<?= e($oldInput['whatsapp'] ?? '') ?>"
                        class="theme-input relative z-[9999] mt-2 w-full border border-white/10 bg-white/5 text-white rounded-xl px-4 py-3 text-sm"
                        placeholder="<?= e(t('form.placeholder.whatsapp')) ?>">
                </div>

                <div class="sm:col-span-2">
                    <label for="fAddress" class="text-mist/60 text-xs uppercase tracking-wider font-medium">
                        <?= e(t('form.address')) ?>
                    </label>
                    <textarea
                        id="fAddress"
                        name="address"
                        rows="2"
                        required
                        class="theme-input relative z-[9999] mt-2 w-full border border-white/10 bg-white/5 text-white rounded-xl px-4 py-3 text-sm"
                        placeholder="<?= e(t('form.placeholder.address')) ?>"><?= e($oldInput['address'] ?? '') ?></textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="fTopic" class="text-mist/60 text-xs uppercase tracking-wider font-medium">
                        <?= e(t('form.topic')) ?>
                    </label>

                    <select
                        id="fTopic"
                        name="topic"
                        required
                        class="theme-input relative z-[9999] mt-2 w-full border border-white/10 bg-slate-900 text-white rounded-xl px-4 py-3 text-sm cursor-pointer">
                        <option value="">-- <?= e(t('form.placeholder.topic')) ?> --</option>
                        <?php foreach ($topics as $topic): ?>
                            <option value="<?= e($topic) ?>" <?= ($oldInput['topic'] ?? '') === $topic ? 'selected' : '' ?>>
                                <?= e($topic) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="fEmail" class="text-mist/60 text-xs uppercase tracking-wider font-medium">
                        <?= e(t('form.email_optional')) ?>
                    </label>
                    <input
                        id="fEmail"
                        name="email"
                        type="email"
                        value="<?= e($oldInput['email'] ?? '') ?>"
                        class="theme-input relative z-[9999] mt-2 w-full border border-white/10 bg-white/5 text-white rounded-xl px-4 py-3 text-sm"
                        placeholder="<?= e(t('form.placeholder.email_optional')) ?>">
                </div>

                <div class="sm:col-span-2">
                    <label for="fMessage" class="text-mist/60 text-xs uppercase tracking-wider font-medium">
                        <?= e(t('form.message')) ?>
                    </label>

                    <textarea
                        id="fMessage"
                        name="message"
                        rows="5"
                        required
                        class="theme-input relative z-[9999] mt-2 w-full border border-white/10 bg-white/5 text-white rounded-xl px-4 py-3 text-sm"
                        placeholder="<?= e(t('form.placeholder.message')) ?>"><?= e($oldInput['message'] ?? '') ?></textarea>
                </div>

                <div class="sm:col-span-2 flex flex-col gap-3">
                    <button
                        type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-brass-500 hover:bg-brass-400 text-ink-950 px-7 py-3.5 rounded-full font-semibold">
                        <?= e(t('form.submit_whatsapp')) ?>
                    </button>
                    <p class="text-xs text-mist/45 leading-relaxed">
                        <?= e(t('form.note_whatsapp')) ?>
                    </p>
                </div>

            </form>
        </div>
    </div>
</section>