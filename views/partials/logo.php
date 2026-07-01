<?php
$logoClass = $logoClass ?? '';
$logoWrapperClass = $logoWrapperClass ?? 'bg-white rounded-lg shadow-sm';
$logoImgClass = $logoImgClass ?? 'block w-full h-auto object-contain';
$logoAlt = $logoAlt ?? config('name');
?>

<span class="inline-flex items-center justify-center shrink-0 overflow-hidden <?= e($logoWrapperClass) ?> <?= e($logoClass) ?>">
    <img src="<?= asset('images/logo.jpg') ?>" alt="<?= e($logoAlt) ?>" class="<?= e($logoImgClass) ?>">
</span>