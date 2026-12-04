<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<section class="mx-auto max-w-6xl px-4 py-10">
	<div class="flex flex-wrap items-end justify-between gap-4">
		<div>
			<h1 class="text-3xl font-black tracking-tight text-slate-900">Produk</h1>
			<p class="mt-1 text-sm text-slate-500"><?= (int) $total ?> produk ditemukan.</p>
		</div>
	</div>

	<form method="get" action="<?= site_url('produk') ?>" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:grid-cols-[1fr_220px_200px_auto]">
		<div>
			<label for="q" class="sr-only">Cari produk</label>
			<input type="search" id="q" name="q" value="<?= html_escape($filters['q']) ?>" placeholder="Cari nama atau brand..." class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400">
		</div>
		<div>
			<label for="kategori" class="sr-only">Kategori</label>
			<select id="kategori" name="kategori" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-indigo-400">
				<option value="">Semua kategori</option>
				<?php foreach ($categories as $category): ?>
					<option value="<?= html_escape($category->slug) ?>" <?= $filters['category'] === $category->slug ? 'selected' : '' ?>><?= html_escape($category->name) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div>
			<label for="sort" class="sr-only">Urutkan</label>
			<select id="sort" name="sort" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-indigo-400">
				<option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Terbaru</option>
				<option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Harga terendah</option>
				<option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Harga tertinggi</option>
			</select>
		</div>
		<button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Terapkan</button>
	</form>

	<?php if (empty($products)): ?>
		<div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
			<p class="text-lg font-bold text-slate-900">Produk tidak ditemukan</p>
			<p class="mt-2 text-sm text-slate-500">Coba kata kunci atau kategori lain.</p>
			<a href="<?= site_url('produk') ?>" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-700">Reset filter</a>
		</div>
	<?php else: ?>
		<div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
			<?php foreach ($products as $product): ?>
				<?php $this->load->view('products/_card', array('product' => $product)); ?>
			<?php endforeach; ?>
		</div>
		<?= $pagination ?>
	<?php endif; ?>
</section>
