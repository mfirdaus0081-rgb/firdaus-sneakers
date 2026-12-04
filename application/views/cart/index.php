<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $errors = validation_errors(); ?>

<section class="mx-auto max-w-6xl px-4 py-10">
	<div class="flex flex-wrap items-end justify-between gap-4">
		<div>
			<h1 class="text-3xl font-black tracking-tight text-slate-900">Keranjang</h1>
			<p class="mt-1 text-sm text-slate-500">Periksa pesanan sebelum mengirimnya ke WhatsApp.</p>
		</div>
		<a href="<?= site_url('produk') ?>" class="text-sm font-bold text-indigo-600 hover:text-indigo-700">Lanjut belanja</a>
	</div>

	<?php if (empty($cart_items)): ?>
		<div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center">
			<div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-3xl" aria-hidden="true">&#128722;</div>
			<p class="mt-4 text-lg font-bold text-slate-900">Keranjang masih kosong</p>
			<p class="mt-2 text-sm text-slate-500">Pilih sepatu favoritmu terlebih dahulu.</p>
			<a href="<?= site_url('produk') ?>" class="mt-5 inline-flex rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Lihat Produk</a>
		</div>
	<?php else: ?>
		<div class="mt-8 grid gap-6 lg:grid-cols-[1.35fr_0.65fr]">
			<div class="space-y-4">
				<?php foreach ($cart_items as $item): ?>
					<?php $imageUrl = product_image_url($item['product']->image); ?>
					<div class="rounded-2xl border border-slate-200 bg-white p-4">
						<div class="flex gap-4">
							<div class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-slate-100">
								<?php if ($imageUrl !== ''): ?>
									<img src="<?= html_escape($imageUrl) ?>" alt="<?= html_escape($item['product']->name) ?>" class="h-full w-full object-cover">
								<?php else: ?>
									<div class="flex h-full w-full items-center justify-center text-3xl text-slate-300" aria-hidden="true">&#128095;</div>
								<?php endif; ?>
							</div>

							<div class="min-w-0 flex-1">
								<a href="<?= site_url('produk/' . $item['product']->slug) ?>" class="line-clamp-2 text-sm font-bold text-slate-900 hover:text-indigo-600"><?= html_escape($item['product']->name) ?></a>
								<p class="mt-1 text-xs text-slate-500">Ukuran <?= html_escape($item['size']) ?> &middot; Stok <?= (int) $item['stock'] ?></p>
								<p class="mt-1 text-sm font-semibold text-slate-700"><?= rupiah($item['product']->price) ?></p>

								<div class="mt-3 flex flex-wrap items-end gap-3">
									<?= form_open('keranjang/update', array('class' => 'flex items-end gap-2')) ?>
										<input type="hidden" name="key" value="<?= html_escape($item['key']) ?>">
										<div>
											<label for="qty-<?= html_escape($item['key']) ?>" class="block text-[11px] font-semibold text-slate-500">Qty</label>
											<input type="number" id="qty-<?= html_escape($item['key']) ?>" name="qty" value="<?= (int) $item['qty'] ?>" min="1" max="<?= (int) $item['stock'] ?>" class="mt-1 w-20 rounded-lg border border-slate-200 px-2 py-1.5 text-sm outline-none focus:border-indigo-400">
										</div>
										<button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700 hover:border-indigo-300 hover:text-indigo-600">Update</button>
									<?= form_close() ?>

									<?= form_open('keranjang/hapus') ?>
										<input type="hidden" name="key" value="<?= html_escape($item['key']) ?>">
										<button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50">Hapus</button>
									<?= form_close() ?>
								</div>
							</div>

							<div class="text-right">
								<p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Subtotal</p>
								<p class="mt-1 text-sm font-black text-slate-900"><?= rupiah($item['subtotal']) ?></p>
							</div>
						</div>
					</div>
				<?php endforeach; ?>

				<div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-5 py-4">
					<span class="text-sm font-bold text-slate-900">Total</span>
					<span class="text-xl font-black text-indigo-600"><?= rupiah($cart_total) ?></span>
				</div>
			</div>

			<aside class="self-start rounded-2xl border border-slate-200 bg-white p-5">
				<h2 class="text-lg font-black text-slate-900">Data Pembeli</h2>
				<p class="mt-1 text-xs leading-relaxed text-slate-500">Data ini akan disertakan dalam pesan WhatsApp.</p>

				<?php if ($errors !== ''): ?>
					<div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
						<?= $errors ?>
					</div>
				<?php endif; ?>

				<?= form_open('keranjang/checkout', array('class' => 'mt-4 space-y-4')) ?>
					<div>
						<label for="customer_name" class="block text-sm font-semibold text-slate-700">Nama</label>
						<input type="text" id="customer_name" name="customer_name" value="<?= set_value('customer_name') ?>" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" required>
					</div>
					<div>
						<label for="customer_phone" class="block text-sm font-semibold text-slate-700">Nomor WhatsApp</label>
						<input type="tel" id="customer_phone" name="customer_phone" value="<?= set_value('customer_phone') ?>" placeholder="0812xxxxxxx" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" required>
					</div>
					<div>
						<label for="customer_address" class="block text-sm font-semibold text-slate-700">Alamat pengiriman</label>
						<textarea id="customer_address" name="customer_address" rows="3" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400" required><?= set_value('customer_address') ?></textarea>
					</div>
					<div>
						<label for="notes" class="block text-sm font-semibold text-slate-700">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
						<textarea id="notes" name="notes" rows="2" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-indigo-400"><?= set_value('notes') ?></textarea>
					</div>
					<button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-700">Pesan via WhatsApp</button>
				<?= form_close() ?>

				<p class="mt-4 text-xs leading-relaxed text-slate-400">Stok dan pembayaran dikonfirmasi oleh admin melalui WhatsApp. Pesanan belum dianggap final sebelum dikonfirmasi.</p>
			</aside>
		</div>
	<?php endif; ?>
</section>
