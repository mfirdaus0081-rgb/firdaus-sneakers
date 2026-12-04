<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="mb-6">
	<a href="<?= site_url('admin/kategori') ?>" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">&larr; Kembali ke kategori</a>
	<h1 class="mt-3 text-2xl font-black tracking-tight text-slate-900"><?= html_escape($title) ?></h1>
	<p class="mt-1 text-sm text-slate-500">Slug dibuat otomatis dari nama kategori.</p>
</div>

<div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6">
	<?php $validationErrors = validation_errors(); ?>
	<?php if ($validationErrors !== ''): ?>
		<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= $validationErrors ?></div>
	<?php endif; ?>

	<?= form_open($form_action, array('class' => 'space-y-5')) ?>
		<div>
			<label for="name" class="block text-sm font-semibold text-slate-700">Nama kategori</label>
			<input type="text" id="name" name="name" value="<?= set_value('name', $category ? $category->name : '') ?>" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" required>
		</div>

		<div>
			<label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
			<textarea id="description" name="description" rows="4" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400"><?= set_value('description', $category ? $category->description : '') ?></textarea>
		</div>

		<label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
			<input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600" <?= set_checkbox('is_active', '1', $is_active) ?>>
			Tampilkan kategori di toko
		</label>

		<div class="flex items-center gap-3 border-t border-slate-100 pt-5">
			<button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Simpan</button>
			<a href="<?= site_url('admin/kategori') ?>" class="text-sm font-semibold text-slate-500 hover:text-slate-700">Batal</a>
		</div>
	<?= form_close() ?>
</div>
