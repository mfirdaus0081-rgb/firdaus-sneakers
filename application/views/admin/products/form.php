<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$selectedCategory = (string) set_value('category_id', $product ? $product->category_id : '');
$isActive = $this->input->method() === 'post' ? (bool) $this->input->post('is_active') : ($product ? (bool) $product->is_active : TRUE);
$isFeatured = $this->input->method() === 'post' ? (bool) $this->input->post('is_featured') : ($product ? (bool) $product->is_featured : FALSE);
$currentImage = $product ? product_image_url($product->image) : '';

$variantRows = array();
foreach ($variants as $variant)
{
	if (is_object($variant))
	{
		$variantRows[] = array('size' => $variant->size, 'stock' => $variant->stock);
	}
	else
	{
		$variantRows[] = array(
			'size' => isset($variant['size']) ? $variant['size'] : '',
			'stock' => isset($variant['stock']) ? $variant['stock'] : '',
		);
	}
}
if (empty($variantRows))
{
	$variantRows[] = array('size' => '', 'stock' => '');
}
?>

<div class="mb-6">
	<a href="<?= site_url('admin/produk') ?>" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">&larr; Kembali ke produk</a>
	<h1 class="mt-3 text-2xl font-black tracking-tight text-slate-900"><?= html_escape($title) ?></h1>
	<p class="mt-1 text-sm text-slate-500">Kelola informasi produk, gambar, dan stok per ukuran.</p>
</div>

<?php $validationErrors = validation_errors(); ?>
<?php if ($validationErrors !== ''): ?>
	<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= $validationErrors ?></div>
<?php endif; ?>
<?php if ( ! empty($error)): ?>
	<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= html_escape($error) ?></div>
<?php endif; ?>

<?= form_open_multipart($form_action, array('class' => 'grid gap-6 lg:grid-cols-[1.4fr_0.6fr]')) ?>
	<div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6">
		<div>
			<label for="name" class="block text-sm font-semibold text-slate-700">Nama produk</label>
			<input type="text" id="name" name="name" value="<?= set_value('name', $product ? $product->name : '') ?>" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" required>
		</div>

		<div class="grid gap-4 sm:grid-cols-2">
			<div>
				<label for="brand" class="block text-sm font-semibold text-slate-700">Brand</label>
				<input type="text" id="brand" name="brand" value="<?= set_value('brand', $product ? $product->brand : '') ?>" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400">
			</div>
			<div>
				<label for="price" class="block text-sm font-semibold text-slate-700">Harga (Rp)</label>
				<input type="number" id="price" name="price" min="0" step="1000" value="<?= set_value('price', $product ? $product->price : '') ?>" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" required>
			</div>
		</div>

		<div>
			<label for="category_id" class="block text-sm font-semibold text-slate-700">Kategori</label>
			<select id="category_id" name="category_id" class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-indigo-400" required>
				<option value="">Pilih kategori</option>
				<?php foreach ($categories as $category): ?>
					<option value="<?= (int) $category->id ?>" <?= $selectedCategory === (string) $category->id ? 'selected' : '' ?>><?= html_escape($category->name) ?></option>
				<?php endforeach; ?>
			</select>
			<?php if ( ! empty($category_error)): ?>
				<p class="mt-1 text-xs font-semibold text-red-600"><?= html_escape($category_error) ?></p>
			<?php endif; ?>
		</div>

		<div>
			<label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi</label>
			<textarea id="description" name="description" rows="6" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" required><?= set_value('description', $product ? $product->description : '') ?></textarea>
		</div>

		<div class="border-t border-slate-100 pt-5">
			<div class="flex flex-wrap items-center justify-between gap-2">
				<div>
					<h2 class="text-sm font-bold text-slate-900">Ukuran &amp; stok</h2>
					<p class="mt-1 text-xs text-slate-500">Tambahkan satu baris untuk setiap ukuran.</p>
				</div>
				<button type="button" id="add-variant" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700 hover:border-indigo-300 hover:text-indigo-600">+ Tambah ukuran</button>
			</div>

			<?php if ( ! empty($variant_error)): ?>
				<p class="mt-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700"><?= html_escape($variant_error) ?></p>
			<?php endif; ?>

			<div id="variant-rows" class="mt-3 space-y-2">
				<?php foreach ($variantRows as $index => $row): ?>
					<div class="variant-row flex items-end gap-2">
						<div class="flex-1">
							<label class="sr-only">Ukuran</label>
							<input type="text" name="variants[<?= (int) $index ?>][size]" value="<?= html_escape($row['size']) ?>" placeholder="Contoh: 42" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-indigo-400">
						</div>
						<div class="w-28">
							<label class="sr-only">Stok</label>
							<input type="number" name="variants[<?= (int) $index ?>][stock]" min="0" value="<?= html_escape($row['stock']) ?>" placeholder="0" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-indigo-400">
						</div>
						<button type="button" data-remove-row class="rounded-lg px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50">Hapus</button>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<aside class="space-y-5">
		<div class="rounded-2xl border border-slate-200 bg-white p-6">
			<h2 class="text-sm font-bold text-slate-900">Gambar produk</h2>
			<div class="mt-3 overflow-hidden rounded-xl border border-dashed border-slate-200 bg-slate-50">
				<div id="image-placeholder" class="flex aspect-square flex-col items-center justify-center text-slate-300 <?= $currentImage !== '' ? 'hidden' : '' ?>">
					<span class="text-5xl" aria-hidden="true">&#128095;</span>
					<span class="mt-2 text-xs font-medium text-slate-400">Belum ada gambar</span>
				</div>
				<img id="image-preview" src="<?= html_escape($currentImage) ?>" alt="" class="aspect-square w-full object-cover <?= $currentImage === '' ? 'hidden' : '' ?>">
			</div>
			<input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="mt-3 block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-indigo-700">
			<p class="mt-2 text-xs text-slate-400">JPG, PNG, atau WEBP. Maksimal 2 MB.<?= $product ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' ?></p>
			<?php if ( ! empty($upload_error)): ?>
				<p class="mt-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700"><?= html_escape($upload_error) ?></p>
			<?php endif; ?>
		</div>

		<div class="rounded-2xl border border-slate-200 bg-white p-6">
			<h2 class="text-sm font-bold text-slate-900">Status</h2>
			<div class="mt-3 space-y-3">
				<label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
					<input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600" <?= $isActive ? 'checked' : '' ?>>
					Aktif dan tampil di toko
				</label>
				<label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
					<input type="checkbox" name="is_featured" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600" <?= $isFeatured ? 'checked' : '' ?>>
					Tampilkan sebagai produk unggulan
				</label>
			</div>
		</div>

		<div class="rounded-2xl border border-slate-200 bg-white p-6">
			<button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white hover:bg-indigo-700">Simpan Produk</button>
			<a href="<?= site_url('admin/produk') ?>" class="mt-3 block text-center text-sm font-semibold text-slate-500 hover:text-slate-700">Batal</a>
		</div>
	</aside>
<?= form_close() ?>

<script>
	(function () {
		var addButton = document.getElementById('add-variant');
		var rows = document.getElementById('variant-rows');
		var index = <?= count($variantRows) ?>;

		if (!addButton || !rows) return;

		addButton.addEventListener('click', function () {
			var row = document.createElement('div');
			row.className = 'variant-row flex items-end gap-2';
			row.innerHTML =
				'<div class="flex-1"><label class="sr-only">Ukuran</label><input type="text" name="variants[' + index + '][size]" placeholder="Contoh: 42" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-indigo-400"></div>' +
				'<div class="w-28"><label class="sr-only">Stok</label><input type="number" name="variants[' + index + '][stock]" min="0" value="0" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-indigo-400"></div>' +
				'<button type="button" data-remove-row class="rounded-lg px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50">Hapus</button>';
			rows.appendChild(row);
			index++;
		});

		rows.addEventListener('click', function (event) {
			var removeButton = event.target.closest('[data-remove-row]');

			if (removeButton) {
				removeButton.closest('.variant-row').remove();
			}
		});

		var input = document.getElementById('image');
		var preview = document.getElementById('image-preview');
		var placeholder = document.getElementById('image-placeholder');

		if (input && preview) {
			input.addEventListener('change', function () {
				if (!input.files || !input.files[0]) return;

				preview.src = URL.createObjectURL(input.files[0]);
				preview.classList.remove('hidden');

				if (placeholder) {
					placeholder.classList.add('hidden');
				}
			});
		}
	})();
</script>
