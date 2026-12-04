<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape($title) ?> | <?= html_escape($settings->store_name) ?></title>
	<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-10">
	<div class="w-full max-w-md">
		<div class="text-center">
			<a href="<?= site_url() ?>" class="inline-flex items-center gap-2 text-lg font-black tracking-tight text-slate-900">
				<span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-sm font-black text-white">FS</span>
				<span>FIRDAUS<span class="text-indigo-600">SNEAKERS</span></span>
			</a>
			<h1 class="mt-6 text-2xl font-black text-slate-900">Login Admin</h1>
			<p class="mt-1 text-sm text-slate-500">Masuk untuk mengelola toko.</p>
		</div>

		<div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
			<?php if ( ! empty($error)): ?>
				<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= html_escape($error) ?></div>
			<?php endif; ?>

			<?php $validationErrors = validation_errors(); ?>
			<?php if ($validationErrors !== ''): ?>
				<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= $validationErrors ?></div>
			<?php endif; ?>

			<?= form_open('admin/login', array('class' => 'space-y-4')) ?>
				<div>
					<label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
					<input type="email" id="email" name="email" value="<?= set_value('email') ?>" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" autocomplete="username" required>
				</div>
				<div>
					<label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
					<input type="password" id="password" name="password" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" autocomplete="current-password" required>
				</div>
				<button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white hover:bg-indigo-700">Masuk</button>
			<?= form_close() ?>
		</div>

		<p class="mt-5 text-center text-sm text-slate-500"><a href="<?= site_url() ?>" class="font-semibold text-indigo-600 hover:text-indigo-700">Kembali ke toko</a></p>
	</div>
</body>
</html>
