<div class="hidden md:flex justify-between items-center bg-ink-950 text-mist/50 text-[11px] px-8 py-2.5 border-b border-white/5 relative z-40">
  <div class="flex items-center gap-6 flex-wrap">
    <span class="flex items-center gap-1.5">
      <i data-lucide="phone" class="w-3.5 h-3.5 text-brass-400"></i>
      <?= e(config('contact.phone')) ?>
    </span>
    <span class="flex items-center gap-1.5">
      <i data-lucide="mail" class="w-3.5 h-3.5 text-brass-400"></i>
      <?= e(config('contact.email')) ?>
    </span>
    <span class="flex items-center gap-1.5">
      <i data-lucide="map-pin" class="w-3.5 h-3.5 text-brass-400"></i>
      <?= e(config('contact.address_short')) ?>
    </span>
  </div>
  <span class="flex items-center gap-1.5">
    <i data-lucide="circle" class="w-2 h-2 text-jade-400 fill-jade-400"></i>
    <?= e(config('contact.hours')) ?>
  </span>
</div>
