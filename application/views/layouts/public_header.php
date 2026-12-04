<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$pageTitle = isset($title) && $title !== '' ? $title . ' | ' . $settings->store_name : $settings->store_name;
$cartCount = cart_count();
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape($pageTitle) ?></title>
	<meta name="description" content="<?= html_escape($settings->tagline) ?>">
	<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800">
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
	<div class="mx-auto max-w-6xl px-4">
		<div class="flex h-16 items-center justify-between gap-3">
			<a href="<?= site_url() ?>" class="flex items-center gap-2 text-lg font-black tracking-tight text-slate-900">
				<span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-sm font-black text-white">FS</span>
				<span>FIRDAUS<span class="text-indigo-600">SNEAKERS</span></span>
			</a>

			<nav class="hidden items-center gap-6 md:flex">
				<a href="<?= site_url() ?>" class="text-sm font-medium <?= nav_is_active('', TRUE) ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' ?>">Beranda</a>
				<a href="<?= site_url('produk') ?>" class="text-sm font-medium <?= nav_is_active('produk') ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' ?>">Produk</a>
				<a href="<?= site_url('tentang-kami') ?>" class="text-sm font-medium <?= nav_is_active('tentang-kami') ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' ?>">Tentang Kami</a>
			</nav>

			<div class="flex items-center gap-2">
				<a href="<?= site_url('keranjang') ?>" class="relative inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-indigo-300 hover:text-indigo-600">
					<span>Keranjang</span>
					<?php if ($cartCount > 0): ?>
						<span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-indigo-600 px-1 text-[11px] font-bold text-white"><?= (int) $cartCount ?></span>
					<?php endif; ?>
				</a>

				<button type="button" id="public-menu-button" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 md:hidden" aria-label="Buka menu" aria-expanded="false">
					<svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
						<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
					</svg>
				</button>
			</div>
		</div>

		<div id="public-mobile-menu" class="hidden border-t border-slate-100 py-3 md:hidden">
			<nav class="flex flex-col gap-1">
				<a href="<?= site_url() ?>" class="rounded-lg px-3 py-2 text-sm font-medium <?= nav_is_active('', TRUE) ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' ?>">Beranda</a>
				<a href="<?= site_url('produk') ?>" class="rounded-lg px-3 py-2 text-sm font-medium <?= nav_is_active('produk') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' ?>">Produk</a>
				<a href="<?= site_url('tentang-kami') ?>" class="rounded-lg px-3 py-2 text-sm font-medium <?= nav_is_active('tentang-kami') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' ?>">Tentang Kami</a>
				<a href="<?= site_url('keranjang') ?>" class="rounded-lg px-3 py-2 text-sm font-medium <?= nav_is_active('keranjang') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' ?>">Keranjang</a>
			</nav>
		</div>
	</div>
</header>

<main class="flex-1">
	<?php $this->load->view('layouts/flash'); ?>
