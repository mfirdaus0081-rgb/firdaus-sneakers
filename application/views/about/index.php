<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<section class="mx-auto max-w-6xl px-4 py-12">
	<div class="grid gap-10 md:grid-cols-[1.2fr_0.8fr] md:items-start">
		<div>
			<span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold uppercase tracking-wide text-indigo-600">Tentang Kami</span>
			<h1 class="mt-4 text-4xl font-black leading-tight tracking-tight text-slate-900"><?= html_escape($settings->store_name) ?></h1>
			<p class="mt-3 text-lg text-slate-500"><?= html_escape($settings->tagline) ?></p>

			<div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 text-sm leading-relaxed text-slate-600">
				<?php if ( ! empty($settings->about_text)): ?>
					<?= nl2br(html_escape($settings->about_text)) ?>
				<?php else: ?>
					<p>Informasi tentang toko belum diisi. Admin dapat menambahkannya melalui halaman pengaturan.</p>
				<?php endif; ?>
			</div>
		</div>

		<div class="space-y-4">
			<div class="rounded-2xl border border-slate-200 bg-white p-6">
				<h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Kontak</h2>
				<ul class="mt-4 space-y-3 text-sm text-slate-600">
					<?php if ( ! empty($settings->address)): ?>
						<li><span class="font-semibold text-slate-900">Alamat:</span><br><?= html_escape($settings->address) ?></li>
					<?php endif; ?>
					<?php if ( ! empty($settings->whatsapp_number)): ?>
						<li><span class="font-semibold text-slate-900">WhatsApp:</span><br><a href="<?= html_escape(wa_link($settings->whatsapp_number)) ?>" target="_blank" rel="noopener" class="text-indigo-600 hover:text-indigo-700"><?= html_escape($settings->whatsapp_number) ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty($settings->email)): ?>
						<li><span class="font-semibold text-slate-900">Email:</span><br><a href="mailto:<?= html_escape($settings->email) ?>" class="text-indigo-600 hover:text-indigo-700"><?= html_escape($settings->email) ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty($settings->instagram)): ?>
						<li><span class="font-semibold text-slate-900">Instagram:</span><br><a href="https://instagram.com/<?= html_escape(ltrim($settings->instagram, '@')) ?>" target="_blank" rel="noopener" class="text-indigo-600 hover:text-indigo-700"><?= html_escape($settings->instagram) ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="rounded-2xl bg-indigo-600 p-6 text-white">
				<h2 class="text-lg font-black">Butuh bantuan memilih ukuran?</h2>
				<p class="mt-2 text-sm text-indigo-100">Hubungi kami lewat WhatsApp, kami bantu cek stok dan rekomendasi ukuran.</p>
				<a href="<?= html_escape(wa_link($settings->whatsapp_number, 'Halo ' . $settings->store_name . ', saya butuh bantuan memilih sepatu.')) ?>" target="_blank" rel="noopener" class="mt-4 inline-flex rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-indigo-700 hover:bg-indigo-50">Chat WhatsApp</a>
			</div>
		</div>
	</div>
</section>
