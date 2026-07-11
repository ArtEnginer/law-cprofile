<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($meta['title'] ?? config('name')) ?></title>
<meta name="description" content="<?= e($meta['description'] ?? config('description')) ?>">
<script>
  (function () {
    var theme = localStorage.getItem('ash-theme') || 'dark';
    if (theme === 'light') document.documentElement.classList.add('light');
    document.documentElement.classList.add('is-loading');
  })();
</script>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700;9..144,800;9..144,900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          ink: { 950:'#05070d', 900:'#0a0e1a', 800:'#101627', 700:'#1a2238', 600:'#262f4d' },
          brass: { 500:'#c9a24b', 400:'#dcb96a', 300:'#ead999', 600:'#a9822f' },
          jade: { 500:'#1f6f5c', 400:'#2c8e74' },
          mist: {
            DEFAULT: 'rgb(var(--mist-rgb) / <alpha-value>)',
          }
        },
        fontFamily: {
          display: ['"Fraunces"','serif'],
          sans: ['Inter','sans-serif']
        }
      }
    }
  }
</script>
<link rel="stylesheet" href="<?= asset('css/main.css') ?>?v=5">
