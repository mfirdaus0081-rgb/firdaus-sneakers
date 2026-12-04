<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$imageUrl = product_image_url($product->image);
$totalStock = (int) $product->total_stock;
$maxStock = 0;
foreach ($variants as $variant) {
	$maxStock = max($maxStock, (int) $variant->stock);
}
?>

<section class="mx-auto max-w-6xl px-4 py-8">
	<nav class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
		<a href="<?= site_url() ?>" class="hover:text-indigo-600">Beranda</a>
		<span>/</span>
		<a href="<?= site_url('produk') ?>" class="hover:text-indigo-600">Produk</a>
		<?php if ( ! empty($product->category_slug)): ?>
			<span>/</span>
			<a href="<?= site_url('produk?kategori=' . urlencode($product->category_slug)) ?>" class="hover:text-indigo-600"><?= html_escape($product->category_name) ?></a>
		<?php endif; ?>
		<span>/</span>
		<span class="text-slate-800"><?= html_escape($product->name) ?></span>
	</nav>

	<div class="mt-6 grid gap-8 md:grid-cols-2">
		<div class="overflow-hidden rounded-3xl border border-slate-200 bg-white">
			<div class="aspect-square bg-slate-100">
				<?php if ($imageUrl !== ''): ?>
					<img src="<?= html_escape($imageUrl) ?>" alt="<?= html_escape($product->name) ?>" class="h-full w-full object-cover">
				<?php else: ?>
					<div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-slate-100 via-white to-indigo-50 text-slate-300">
						<span class="text-8xl" aria-hidden="true">&#128095;</span>
						<span class="mt-3 text-sm font-medium text-slate-400">Foto belum tersedia</span>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div>
			<p class="text-xs font-bold uppercase tracking-wide text-indigo-600"><?= html_escape($product->brand) ?></p>
			<h1 class="mt-2 text-3xl font-black leading-tight tracking-tight text-slate-900"><?= html_escape($product->name) ?></h1>
			<p class="mt-2 text-sm text-slate-500"><?= html_escape($product->category_name) ?></p>
			<p class="mt-5 text-3xl font-black text-slate-900"><?= rupiah($product->price) ?></p>

			<div class="mt-2 text-sm <?= $totalStock > 0 ? 'text-emerald-600' : 'text-red-600' ?>">
				<?= $totalStock > 0 ? 'Total stok tersedia: ' . $totalStock . ' pasang' : 'Stok habis' ?>
			</div>

			<div class="mt-6 border-t border-slate-200 pt-6">
				<p class="text-sm font-bold text-slate-900">Pilih ukuran</p>

				<?php if (empty($variants)): ?>
					<p class="mt-3 rounded-lg bg-slate-100 px-4 py-3 text-sm text-slate-500">Belum ada ukuran yang tersedia.</p>
				<?php else: ?>
					<?= form_open('keranjang/tambah', array('class' => 'mt-3')) ?>
						<input type="hidden" name="product_id" value="<?= (int) $product->id ?>">

						<div class="flex flex-wrap gap-2">
							<?php foreach ($variants as $variant): ?>
								<?php $variantStock = (int) $variant->stock; ?>
								<label class="cursor-pointer">
									<input type="radio" name="size" value="<?= html_escape($variant->size) ?>" data-stock="<?= $variantStock ?>" class="peer sr-only" required <?= $variantStock < 1 ? 'disabled' : '' ?>>
									<span class="flex min-w-16 flex-col items-center rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-bold text-slate-700 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 peer-disabled:cursor-not-allowed peer-disabled:bg-slate-100 peer-disabled:text-slate-300">
										<?= html_escape($variant->size) ?>
										<span class="text-[10px] font-medium"><?= $variantStock > 0 ? 'Stok ' . $variantStock : 'Habis' ?></span>
									</span>
								</label>
							<?php endforeach; ?>
						</div>

						<div class="mt-5 flex flex-wrap items-end gap-3">
							<div>
								<label for="qty" class="block text-xs font-semibold text-slate-600">Jumlah</label>
								<input type="number" id="qty" name="qty" value="1" min="1" max="<?= $maxStock > 0 ? $maxStock : 1 ?>" class="mt-1 w-24 rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-indigo-400">
							</div>
							<button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:bg-slate-300" <?= $totalStock < 1 ? 'disabled' : '' ?>>Tambah ke Keranjang</button>
						</div>
					<?= form_close() ?>
				<?php endif; ?>

				<a href="<?= html_escape(wa_link($settings->whatsapp_number, 'Halo ' . $settings->store_name . ', saya ingin bertanya tentang ' . $product->name . '.')) ?>" target="_blank" rel="noopener" class="mt-3 inline-flex text-sm font-bold text-indigo-600 hover:text-indigo-700">Tanya produk via WhatsApp</a>
			</div>

			<div class="mt-8 border-t border-slate-200 pt-6">
				<h2 class="text-sm font-bold text-slate-900">Deskripsi</h2>
				<div class="mt-2 text-sm leading-relaxed text-slate-600"><?= nl2br(html_escape($product->description)) ?></div>
			</div>
		</div>
	</div>

	<?php if ( ! empty($related)): ?>
		<section class="mt-14">
			<h2 class="text-xl font-black tracking-tight text-slate-900">Produk terkait</h2>
			<div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ($related as $relatedProduct): ?>
					<?php $this->load->view('products/_card', array('product' => $relatedProduct)); ?>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>
</section>

<script>
	(function () {
		var sizeInputs = document.querySelectorAll('input[name="size"]');
		var qty = document.getElementById('qty');

		if (!qty || !sizeInputs.length) return;

		function updateMax() {
			var selected = document.querySelector('input[name="size"]:checked');
			var max = selected ? parseInt(selected.getAttribute('data-stock'), 10) : 1;
			qty.max = max > 0 ? max : 1;

			if (parseInt(qty.value, 10) > max) {
				qty.value = max > 0 ? max : 1;
			}
		}

		sizeInputs.forEach(function (input) {
			input.addEventListener('change', updateMax);
		});
	})();
</script>
