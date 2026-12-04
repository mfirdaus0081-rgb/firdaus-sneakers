<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$imageUrl = product_image_url($product->image);
$stock = (int) $product->total_stock;
$stockLabel = $stock < 1 ? 'Stok habis' : ($stock <= 3 ? 'Stok menipis' : 'Stok tersedia');
$stockClass = $stock < 1 ? 'bg-red-100 text-red-700' : ($stock <= 3 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700');
?>
<a href="<?= site_url('produk/' . $product->slug) ?>" class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-lg">
	<div class="relative aspect-square overflow-hidden bg-slate-100">
		<?php if ($imageUrl !== ''): ?>
			<img src="<?= html_escape($imageUrl) ?>" alt="<?= html_escape($product->name) ?>" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
		<?php else: ?>
			<div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-slate-100 via-white to-indigo-50 text-slate-300">
				<span class="text-6xl" aria-hidden="true">&#128095;</span>
				<span class="mt-2 text-xs font-medium text-slate-400">Foto belum tersedia</span>
			</div>
		<?php endif; ?>

		<?php if ( ! empty($product->is_featured)): ?>
			<span class="absolute left-3 top-3 rounded-full bg-indigo-600 px-2.5 py-1 text-[11px] font-bold text-white">Unggulan</span>
		<?php endif; ?>

		<span class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-[11px] font-bold <?= $stockClass ?>"><?= $stockLabel ?></span>
	</div>

	<div class="flex flex-1 flex-col p-4">
		<p class="text-xs font-semibold uppercase tracking-wide text-indigo-600"><?= html_escape($product->brand) ?></p>
		<h3 class="mt-1 line-clamp-2 text-sm font-bold leading-snug text-slate-900 group-hover:text-indigo-600"><?= html_escape($product->name) ?></h3>
		<p class="mt-1 text-xs text-slate-400"><?= html_escape($product->category_name) ?></p>
		<p class="mt-auto pt-3 text-base font-black text-slate-900"><?= rupiah($product->price) ?></p>
	</div>
</a>
