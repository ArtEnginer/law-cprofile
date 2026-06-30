<!DOCTYPE html>
<html lang="<?= e($lang) ?>" class="scroll-smooth">
<head>
<?php require ROOT_PATH . '/views/partials/head.php'; ?>
</head>
<body class="text-mist antialiased">

<div id="pageLoader" class="page-loader" aria-hidden="true">
  <div class="page-loader__inner">
    <div class="page-loader__scales" aria-hidden="true">
      <svg viewBox="0 0 120 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="page-loader__svg">
        <line x1="60" y1="8" x2="60" y2="88" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
        <line x1="28" y1="88" x2="92" y2="88" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
        <circle cx="60" cy="8" r="4" fill="currentColor"/>
        <g class="page-loader__pan page-loader__pan--left">
          <line x1="60" y1="22" x2="28" y2="42" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <path d="M12 42 H44 C44 42 38 58 28 58 C18 58 12 42 12 42 Z" stroke="currentColor" stroke-width="2" fill="rgba(201,162,75,0.12)"/>
        </g>
        <g class="page-loader__pan page-loader__pan--right">
          <line x1="60" y1="22" x2="92" y2="42" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <path d="M76 42 H108 C108 42 102 58 92 58 C82 58 76 42 76 42 Z" stroke="currentColor" stroke-width="2" fill="rgba(201,162,75,0.12)"/>
        </g>
      </svg>
    </div>
    <p class="page-loader__brand font-display"><?= e(config('name')) ?></p>
    <p class="page-loader__tagline"><?= e(config('tagline')) ?></p>
    <div class="page-loader__bar"><span></span></div>
  </div>
</div>

<div id="progress"></div>

<?php require ROOT_PATH . '/views/partials/topbar.php'; ?>
<?php require ROOT_PATH . '/views/partials/header.php'; ?>

<main>
<?php view_content($page, $viewData); ?>
</main>

<?php require ROOT_PATH . '/views/partials/footer.php'; ?>

<a href="<?= e(config('contact.whatsapp_link')) ?>" target="_blank" rel="noopener" class="magnetic fixed bottom-6 right-6 z-40 bg-jade-500 hover:bg-jade-400 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-2xl" aria-label="WhatsApp">
  <i data-lucide="message-circle" class="w-6 h-6"></i>
</a>

<script src="<?= asset('js/app.js') ?>?v=3"></script>
</body>
</html>
