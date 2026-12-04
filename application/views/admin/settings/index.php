<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="mb-6">
	<h1 class="text-2xl font-black tracking-tight text-slate-900">Pengaturan Toko</h1>
	<p class="mt-1 text-sm text-slate-500">Identitas ini tampil di halaman publik dan pesan WhatsApp.</p>
</div>

<div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6">
	<?php $validationErrors = validation_errors(); ?>
	<?php if ($validationErrors !== ''): ?>
		<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= $validationErrors ?></div>
	<?php endif; ?>
	<?php if ( ! empty($error)): ?>
		<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= html_escape($error) ?></div>
	<?php endif; ?>

	<?= form_open('admin/pengaturan', array('class' => 'space-y-5')) ?>
		<div class="grid gap-4 sm:grid-cols-2">
			<div>
				<label for="store_name" class="block text-sm font-semibold text-slate-700">Nama toko</label>
				<input type="text" id="store_name" name="store_name" value="<?= set_value('store_name', $settings->store_name) ?>" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" required>
			</div>
			<div>
				<label for="whatsapp_number" class="block text-sm font-semibold text-slate-700">Nomor WhatsApp</label>
				<input type="text" id="whatsapp_number" name="whatsapp_number" value="<?= set_value('whatsapp_number', $settings->whatsapp_number) ?>" placeholder="081234567890" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" required>
				<?php if ( ! empty($phone_error)): ?>
					<p class="mt-1 text-xs font-semibold text-red-600"><?= html_escape($phone_error) ?></p>
				<?php endif; ?>
				<p class="mt-1 text-xs text-slate-400">Boleh diawali 0 atau 62. Nomor akan dinormalisasi otomatis.</p>
			</div>
		</div>

		<div>
			<label for="tagline" class="block text-sm font-semibold text-slate-700">Tagline</label>
			<input type="text" id="tagline" name="tagline" value="<?= set_value('tagline', $settings->tagline) ?>" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400">
		</div>

		<div class="grid gap-4 sm:grid-cols-2">
			<div>
				<label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
				<input type="email" id="email" name="email" value="<?= set_value('email', $settings->email) ?>" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400">
			</div>
			<div>
				<label for="instagram" class="block text-sm font-semibold text-slate-700">Instagram</label>
				<input type="text" id="instagram" name="instagram" value="<?= set_value('instagram', $settings->instagram) ?>" placeholder="@firdaussneakers" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400">
			</div>
		</div>

		<div>
			<label for="address" class="block text-sm font-semibold text-slate-700">Alamat</label>
			<textarea id="address" name="address" rows="2" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400"><?= set_value('address', $settings->address) ?></textarea>
		</div>

		<div>
			<label for="about_text" class="block text-sm font-semibold text-slate-700">Tentang toko</label>
			<textarea id="about_text" name="about_text" rows="7" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400"><?= set_value('about_text', $settings->about_text) ?></textarea>
		</div>

		<div class="border-t border-slate-100 pt-5">
			<button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Simpan Pengaturan</button>
		</div>
	<?= form_close() ?>
</div>
