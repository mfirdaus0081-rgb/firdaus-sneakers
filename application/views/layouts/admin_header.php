<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $admin = $this->session->userdata('admin'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape($title) ?> | Admin <?= html_escape($settings->store_name) ?></title>
	<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
<div class="min-h-screen md:flex">
	<aside class="hidden w-64 flex-col bg-slate-900 text-slate-300 md:flex">
		<div class="border-b border-white/10 px-5 py-5">
			<a href="<?= site_url('admin') ?>" class="flex items-center gap-2 text-base font-black tracking-tight text-white">
				<span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-500 text-sm font-black text-white">FS</span>
				<span>Admin Panel</span>
			</a>
			<p class="mt-3 text-xs text-slate-400"><?= html_escape($settings->store_name) ?></p>
		</div>

		<nav class="flex-1 space-y-1 px-3 py-4">
			<a href="<?= site_url('admin') ?>" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium <?= nav_is_active('admin', TRUE) ? 'bg-indigo-600 text-white' : 'hover:bg-white/10 hover:text-white' ?>">
				<span class="h-1.5 w-1.5 rounded-full bg-current"></span> Dashboard
			</a>
			<a href="<?= site_url('admin/kategori') ?>" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium <?= nav_is_active('admin/kategori') ? 'bg-indigo-600 text-white' : 'hover:bg-white/10 hover:text-white' ?>">
				<span class="h-1.5 w-1.5 rounded-full bg-current"></span> Kategori
			</a>
			<a href="<?= site_url('admin/produk') ?>" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium <?= nav_is_active('admin/produk') ? 'bg-indigo-600 text-white' : 'hover:bg-white/10 hover:text-white' ?>">
				<span class="h-1.5 w-1.5 rounded-full bg-current"></span> Produk
			</a>
			<a href="<?= site_url('admin/pengaturan') ?>" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium <?= nav_is_active('admin/pengaturan') ? 'bg-indigo-600 text-white' : 'hover:bg-white/10 hover:text-white' ?>">
				<span class="h-1.5 w-1.5 rounded-full bg-current"></span> Pengaturan
			</a>
			<a href="<?= site_url() ?>" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium hover:bg-white/10 hover:text-white">
				<span class="h-1.5 w-1.5 rounded-full bg-current"></span> Lihat Toko
			</a>
		</nav>

		<div class="border-t border-white/10 p-4">
			<p class="text-sm font-semibold text-white"><?= html_escape($admin['name']) ?></p>
			<p class="truncate text-xs text-slate-400"><?= html_escape($admin['email']) ?></p>
			<?= form_open('admin/logout', array('class' => 'mt-3')) ?>
				<button type="submit" class="w-full rounded-lg border border-white/15 px-3 py-2 text-sm font-semibold text-slate-200 hover:bg-white/10">Logout</button>
			<?= form_close() ?>
		</div>
	</aside>

	<div class="flex min-h-screen flex-1 flex-col">
		<header class="border-b border-slate-200 bg-white px-4 py-3 md:hidden">
			<div class="flex items-center justify-between gap-3">
				<a href="<?= site_url('admin') ?>" class="text-sm font-black text-slate-900">ADMIN <?= html_escape($settings->store_name) ?></a>
				<details class="relative">
					<summary class="cursor-pointer list-none rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">Menu</summary>
					<div class="absolute right-0 z-50 mt-2 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
						<a href="<?= site_url('admin') ?>" class="block rounded-lg px-3 py-2 text-sm <?= nav_is_active('admin', TRUE) ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' ?>">Dashboard</a>
						<a href="<?= site_url('admin/kategori') ?>" class="block rounded-lg px-3 py-2 text-sm <?= nav_is_active('admin/kategori') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' ?>">Kategori</a>
						<a href="<?= site_url('admin/produk') ?>" class="block rounded-lg px-3 py-2 text-sm <?= nav_is_active('admin/produk') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' ?>">Produk</a>
						<a href="<?= site_url('admin/pengaturan') ?>" class="block rounded-lg px-3 py-2 text-sm <?= nav_is_active('admin/pengaturan') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' ?>">Pengaturan</a>
						<a href="<?= site_url() ?>" class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Lihat Toko</a>
						<?= form_open('admin/logout', array('class' => 'mt-1 border-t border-slate-100 pt-1')) ?>
							<button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-red-600 hover:bg-red-50">Logout</button>
						<?= form_close() ?>
					</div>
				</details>
			</div>
		</header>

		<main class="flex-1 p-4 md:p-8">
			<?php $this->load->view('layouts/flash'); ?>
