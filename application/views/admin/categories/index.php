<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
	<div>
		<h1 class="text-2xl font-black tracking-tight text-slate-900">Kategori</h1>
		<p class="mt-1 text-sm text-slate-500">Kelola kategori produk yang tampil di toko.</p>
	</div>
	<a href="<?= site_url('admin/kategori/tambah') ?>" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-700">Tambah Kategori</a>
</div>

<div class="rounded-2xl border border-slate-200 bg-white">
	<?php if (empty($categories)): ?>
		<div class="p-10 text-center">
			<p class="font-bold text-slate-900">Belum ada kategori</p>
			<p class="mt-1 text-sm text-slate-500">Tambahkan kategori pertama untuk mulai mengelompokkan produk.</p>
		</div>
	<?php else: ?>
		<div class="overflow-x-auto">
			<table class="w-full text-left text-sm">
				<thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
					<tr>
						<th class="px-5 py-3 font-bold">Nama</th>
						<th class="px-5 py-3 font-bold">Slug</th>
						<th class="px-5 py-3 font-bold">Produk</th>
						<th class="px-5 py-3 font-bold">Status</th>
						<th class="px-5 py-3 text-right font-bold">Aksi</th>
					</tr>
				</thead>
				<tbody class="divide-y divide-slate-100">
					<?php foreach ($categories as $category): ?>
						<tr>
							<td class="px-5 py-4">
								<p class="font-semibold text-slate-900"><?= html_escape($category->name) ?></p>
								<p class="mt-0.5 text-xs text-slate-400"><?= html_escape(excerpt($category->description, 60)) ?></p>
							</td>
							<td class="px-5 py-4 text-slate-500"><?= html_escape($category->slug) ?></td>
							<td class="px-5 py-4 text-slate-600"><?= (int) $category->product_count ?></td>
							<td class="px-5 py-4">
								<span class="rounded-full px-2.5 py-1 text-[11px] font-bold <?= (int) $category->is_active === 1 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>"><?= (int) $category->is_active === 1 ? 'Aktif' : 'Nonaktif' ?></span>
							</td>
							<td class="px-5 py-4">
								<div class="flex items-center justify-end gap-2">
									<a href="<?= site_url('admin/kategori/edit/' . $category->id) ?>" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700 hover:border-indigo-300 hover:text-indigo-600">Edit</a>
									<?= form_open('admin/kategori/hapus/' . $category->id, array('class' => 'inline', 'onsubmit' => "return confirm('Hapus kategori ini?');")) ?>
										<button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50">Hapus</button>
									<?= form_close() ?>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
</div>
