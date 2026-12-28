<?php // $teks: tampilkan tulisan di samping ikon (sidebar staf). ?>
<button type="button" class="<?= empty($teks) ? 'ikon-btn ' : '' ?>tema-btn" data-tema aria-pressed="false" aria-label="Mode gelap" title="Mode gelap">
<svg class="ikon ikon-bulan" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/></svg>
<svg class="ikon ikon-matahari" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
<?php if (! empty($teks)): ?><span>Mode gelap</span><?php endif; ?>
</button>
