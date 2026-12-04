<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
	<div>
		<h1 class="text-2xl font-black tracking-tight text-slate-900">Dashboard</h1>
		<p class="mt-1 text-sm text-slate-500">Ringkasan aktivitas toko dan stok produk.</p>
	</div>
	<div class="flex gap-2">
		<a href="<?= site_url('admin/produk/tambah') ?>" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-700">Tambah Produk</a>
		<a href="<?= site_url('admin/kategori/tambah') ?>" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:border-indigo-300 hover:text-indigo-600">Tambah Kategori</a>
	</div>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
	<div class="rounded-2xl border border-slate-200 bg-white p-5">
		<p class="text-xs font-bold uppercase tracking-wide text-slate-400">Pengunjung 30 hari</p>
		<p class="mt-2 text-3xl font-black text-slate-900"><?= (int) $visitors30 ?></p>
		<p class="mt-1 text-xs text-slate-500"><?= (int) $views30 ?> page views</p>
	</div>
	<div class="rounded-2xl border border-slate-200 bg-white p-5">
		<p class="text-xs font-bold uppercase tracking-wide text-slate-400">Pengunjung hari ini</p>
		<p class="mt-2 text-3xl font-black text-slate-900"><?= (int) $visitorsToday ?></p>
		<p class="mt-1 text-xs text-slate-500"><?= (int) $viewsToday ?> page views</p>
	</div>
	<div class="rounded-2xl border border-slate-200 bg-white p-5">
		<p class="text-xs font-bold uppercase tracking-wide text-slate-400">Produk</p>
		<p class="mt-2 text-3xl font-black text-slate-900"><?= (int) $productCount ?></p>
		<p class="mt-1 text-xs text-slate-500"><?= (int) $activeProductCount ?> produk aktif</p>
	</div>
	<div class="rounded-2xl border border-slate-200 bg-white p-5">
		<p class="text-xs font-bold uppercase tracking-wide text-slate-400">Kategori</p>
		<p class="mt-2 text-3xl font-black text-slate-900"><?= (int) $categoryCount ?></p>
		<p class="mt-1 text-xs text-slate-500">Total kategori</p>
	</div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
	<section class="rounded-2xl border border-slate-200 bg-white">
		<div class="border-b border-slate-100 px-5 py-4">
			<h2 class="font-bold text-slate-900">Produk paling sering dilihat</h2>
			<p class="mt-1 text-xs text-slate-500">30 hari terakhir.</p>
		</div>

		<?php if (empty($topProducts)): ?>
			<p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada data kunjungan produk.</p>
		<?php else: ?>
			<div class="overflow-x-auto">
				<table class="w-full text-left text-sm">
					<thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
						<tr>
							<th class="px-5 py-3 font-bold">Produk</th>
							<th class="px-5 py-3 text-right font-bold">Views</th>
						</tr>
					</thead>
					<tbody class="divide-y divide-slate-100">
						<?php foreach ($topProducts as $product): ?>
							<tr>
								<td class="px-5 py-3">
									<a href="<?= site_url('produk/' . $product->slug) ?>" target="_blank" rel="noopener" class="font-semibold text-slate-800 hover:text-indigo-600"><?= html_escape($product->name) ?></a>
								</td>
								<td class="px-5 py-3 text-right font-bold text-slate-900"><?= (int) $product->views ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</section>

	<section class="rounded-2xl border border-slate-200 bg-white">
		<div class="border-b border-slate-100 px-5 py-4">
			<h2 class="font-bold text-slate-900">Stok menipis</h2>
			<p class="mt-1 text-xs text-slate-500">Stok 3 atau kurang.</p>
		</div>

		<?php if (empty($lowStock)): ?>
			<p class="px-5 py-8 text-center text-sm text-slate-500">Semua stok masih aman.</p>
		<?php else: ?>
			<div class="overflow-x-auto">
				<table class="w-full text-left text-sm">
					<thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
						<tr>
							<th class="px-5 py-3 font-bold">Produk</th>
							<th class="px-5 py-3 font-bold">Ukuran</th>
							<th class="px-5 py-3 text-right font-bold">Stok</th>
						</tr>
					</thead>
					<tbody class="divide-y divide-slate-100">
						<?php foreach ($lowStock as $variant): ?>
							<tr>
								<td class="px-5 py-3">
									<a href="<?= site_url('admin/produk/edit/' . $variant->id) ?>" class="font-semibold text-slate-800 hover:text-indigo-600"><?= html_escape($variant->name) ?></a>
								</td>
								<td class="px-5 py-3 text-slate-600"><?= html_escape($variant->size) ?></td>
								<td class="px-5 py-3 text-right font-bold <?= (int) $variant->stock === 0 ? 'text-red-600' : 'text-amber-600' ?>"><?= (int) $variant->stock ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</section>
</div>
