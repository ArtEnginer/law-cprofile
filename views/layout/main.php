<!DOCTYPE html>
<html lang="<?= e($lang) ?>" class="scroll-smooth">

<head>
  <?php require ROOT_PATH . '/views/partials/head.php'; ?>
</head>

<body class="text-mist antialiased">

  <div id="pageLoader" class="page-loader" aria-hidden="true">
    <div class="page-loader__inner">
      <div class="page-loader__logo" aria-hidden="true">
        <?php
        $logoClass = 'w-52 sm:w-64';
        $logoWrapperClass = 'bg-white rounded-full p-6 shadow-xl aspect-square flex items-center justify-center';
        $logoImgClass = 'block w-full h-auto object-contain';
        require ROOT_PATH . '/views/partials/logo.php';
        ?>
      </div>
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