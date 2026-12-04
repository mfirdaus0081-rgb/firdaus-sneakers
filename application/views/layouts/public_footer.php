<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
</main>

<footer class="mt-16 border-t border-slate-200 bg-white">
	<div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 md:grid-cols-3">
		<div>
			<div class="flex items-center gap-2 text-lg font-black tracking-tight text-slate-900">
				<span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-sm font-black text-white">FS</span>
				<span>FIRDAUS<span class="text-indigo-600">SNEAKERS</span></span>
			</div>
			<p class="mt-3 text-sm leading-relaxed text-slate-500"><?= html_escape($settings->tagline) ?></p>
		</div>

		<div>
			<h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Navigasi</h2>
			<ul class="mt-3 space-y-2 text-sm text-slate-500">
				<li><a href="<?= site_url('produk') ?>" class="hover:text-indigo-600">Produk</a></li>
				<li><a href="<?= site_url('tentang-kami') ?>" class="hover:text-indigo-600">Tentang Kami</a></li>
				<li><a href="<?= site_url('keranjang') ?>" class="hover:text-indigo-600">Keranjang</a></li>
				<li><a href="<?= site_url('admin/login') ?>" class="hover:text-indigo-600">Login Admin</a></li>
			</ul>
		</div>

		<div>
			<h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Hubungi Kami</h2>
			<ul class="mt-3 space-y-2 text-sm text-slate-500">
				<?php if ( ! empty($settings->address)): ?>
					<li><?= html_escape($settings->address) ?></li>
				<?php endif; ?>
				<?php if ( ! empty($settings->whatsapp_number)): ?>
					<li><a href="<?= html_escape(wa_link($settings->whatsapp_number)) ?>" target="_blank" rel="noopener" class="hover:text-indigo-600">WhatsApp: <?= html_escape($settings->whatsapp_number) ?></a></li>
				<?php endif; ?>
				<?php if ( ! empty($settings->email)): ?>
					<li><a href="mailto:<?= html_escape($settings->email) ?>" class="hover:text-indigo-600"><?= html_escape($settings->email) ?></a></li>
				<?php endif; ?>
				<?php if ( ! empty($settings->instagram)): ?>
					<li><a href="https://instagram.com/<?= html_escape(ltrim($settings->instagram, '@')) ?>" target="_blank" rel="noopener" class="hover:text-indigo-600"><?= html_escape($settings->instagram) ?></a></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>

	<div class="border-t border-slate-100 py-4">
		<p class="mx-auto max-w-6xl px-4 text-xs text-slate-400">&copy; <?= date('Y') ?> <?= html_escape($settings->store_name) ?>. Pesanan dikonfirmasi melalui WhatsApp.</p>
	</div>
</footer>

<script>
	(function () {
		var button = document.getElementById('public-menu-button');
		var menu = document.getElementById('public-mobile-menu');

		if (!button || !menu) return;

		button.addEventListener('click', function () {
			var isOpen = !menu.classList.contains('hidden');
			menu.classList.toggle('hidden');
			button.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
		});
	})();
</script>
</body>
</html>
