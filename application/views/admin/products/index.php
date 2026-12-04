<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
	<div>
		<h1 class="text-2xl font-black tracking-tight text-slate-900">Produk</h1>
		<p class="mt-1 text-sm text-slate-500"><?= (int) $total ?> produk terdaftar.</p>
	</div>
	<a href="<?= site_url('admin/produk/tambah') ?>" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-700">Tambah Produk</a>
</div>

<form method="get" action="<?= site_url('admin/produk') ?>" class="mb-5 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:grid-cols-[1fr_220px_180px_auto]">
	<input type="search" name="q" value="<?= html_escape($filters['q']) ?>" placeholder="Cari nama atau brand..." class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400">
	<select name="kategori" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-indigo-400">
		<option value="">Semua kategori</option>
		<?php foreach ($categories as $category): ?>
			<option value="<?= html_escape($category->slug) ?>" <?= $filters['category'] === $category->slug ? 'selected' : '' ?>><?= html_escape($category->name) ?></option>
		<?php endforeach; ?>
	</select>
	<select name="status" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-indigo-400">
		<option value="">Semua status</option>
		<option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Aktif</option>
		<option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
	</select>
	<button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white hover:bg-slate-700">Filter</button>
</form>

<div class="rounded-2xl border border-slate-200 bg-white">
	<?php if (empty($products)): ?>
		<div class="p-10 text-center">
			<p class="font-bold text-slate-900">Produk tidak ditemukan</p>
			<p class="mt-1 text-sm text-slate-500">Coba ubah filter atau tambahkan produk baru.</p>
		</div>
	<?php else: ?>
		<div class="overflow-x-auto">
			<table class="w-full text-left text-sm">
				<thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
					<tr>
						<th class="px-5 py-3 font-bold">Produk</th>
						<th class="px-5 py-3 font-bold">Kategori</th>
						<th class="px-5 py-3 font-bold">Harga</th>
						<th class="px-5 py-3 font-bold">Stok</th>
						<th class="px-5 py-3 font-bold">Status</th>
						<th class="px-5 py-3 text-right font-bold">Aksi</th>
					</tr>
				</thead>
				<tbody class="divide-y divide-slate-100">
					<?php foreach ($products as $product): ?>
						<?php
						$imageUrl = product_image_url($product->image);
						$stock = (int) $product->total_stock;
						?>
						<tr>
							<td class="px-5 py-4">
								<div class="flex items-center gap-3">
									<div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-slate-100">
										<?php if ($imageUrl !== ''): ?>
											<img src="<?= html_escape($imageUrl) ?>" alt="" class="h-full w-full object-cover">
										<?php else: ?>
											<div class="flex h-full w-full items-center justify-center text-lg text-slate-300" aria-hidden="true">&#128095;</div>
										<?php endif; ?>
									</div>
									<div class="min-w-0">
										<p class="truncate font-semibold text-slate-900"><?= html_escape($product->name) ?></p>
										<p class="text-xs text-slate-400"><?= html_escape($product->brand) ?> <?= ! empty($product->is_featured) ? '&middot; Unggulan' : '' ?></p>
									</div>
								</div>
							</td>
							<td class="px-5 py-4 text-slate-600"><?= html_escape($product->category_name) ?></td>
							<td class="px-5 py-4 font-semibold text-slate-900"><?= rupiah($product->price) ?></td>
							<td class="px-5 py-4">
								<span class="font-bold <?= $stock < 1 ? 'text-red-600' : ($stock <= 3 ? 'text-amber-600' : 'text-emerald-600') ?>"><?= $stock ?></span>
							</td>
							<td class="px-5 py-4">
								<span class="rounded-full px-2.5 py-1 text-[11px] font-bold <?= (int) $product->is_active === 1 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>"><?= (int) $product->is_active === 1 ? 'Aktif' : 'Nonaktif' ?></span>
							</td>
							<td class="px-5 py-4">
								<div class="flex items-center justify-end gap-2">
									<a href="<?= site_url('produk/' . $product->slug) ?>" target="_blank" rel="noopener" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700 hover:border-indigo-300 hover:text-indigo-600">Lihat</a>
									<a href="<?= site_url('admin/produk/edit/' . $product->id) ?>" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700 hover:border-indigo-300 hover:text-indigo-600">Edit</a>
									<?= form_open('admin/produk/hapus/' . $product->id, array('class' => 'inline', 'onsubmit' => "return confirm('Hapus produk ini?');")) ?>
										<button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50">Hapus</button>
									<?= form_close() ?>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php if ($pagination !== ''): ?>
			<div class="border-t border-slate-100 px-5 py-4"><?= $pagination ?></div>
		<?php endif; ?>
	<?php endif; ?>
</div>
