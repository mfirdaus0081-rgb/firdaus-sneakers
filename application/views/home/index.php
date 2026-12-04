<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<section class="bg-gradient-to-br from-indigo-700 via-indigo-800 to-slate-900 text-white">
	<div class="mx-auto grid max-w-6xl gap-10 px-4 py-16 md:grid-cols-2 md:items-center md:py-24">
		<div>
			<span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-wide text-indigo-100">Toko sepatu pria</span>
			<h1 class="mt-5 text-4xl font-black leading-tight tracking-tight sm:text-5xl">Sepatu pria pilihan untuk gaya sehari-hari.</h1>
			<p class="mt-4 max-w-xl text-base leading-relaxed text-indigo-100">Temukan sneakers untuk lari, basket, skate, dan aktivitas kasual. Pilih ukuran, masukkan keranjang, lalu konfirmasi pesanan lewat WhatsApp.</p>
			<div class="mt-8 flex flex-wrap gap-3">
				<a href="<?= site_url('produk') ?>" class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 hover:bg-indigo-50">Lihat Koleksi</a>
				<a href="<?= html_escape(wa_link($settings->whatsapp_number, 'Halo ' . $settings->store_name . ', saya ingin bertanya tentang produk.')) ?>" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-xl border border-white/30 px-5 py-3 text-sm font-bold text-white hover:bg-white/10">Tanya via WhatsApp</a>
			</div>
		</div>

		<div class="hidden md:block">
			<div class="rounded-3xl border border-white/15 bg-white/10 p-6 backdrop-blur">
				<p class="text-sm font-bold uppercase tracking-wide text-indigo-200">Kenapa belanja di sini?</p>
				<div class="mt-5 space-y-4">
					<div class="rounded-2xl bg-white/10 p-4">
						<p class="font-bold">Pilihan ukuran lengkap</p>
						<p class="mt-1 text-sm text-indigo-100">Stok ditampilkan per ukuran agar lebih jelas.</p>
					</div>
					<div class="rounded-2xl bg-white/10 p-4">
						<p class="font-bold">Pesan mudah lewat WhatsApp</p>
						<p class="mt-1 text-sm text-indigo-100">Keranjang otomatis menyusun detail pesanan.</p>
					</div>
					<div class="rounded-2xl bg-white/10 p-4">
						<p class="font-bold">Fokus pada sepatu pria</p>
						<p class="mt-1 text-sm text-indigo-100">Koleksi dipilih untuk kebutuhan harian dan olahraga.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="mx-auto max-w-6xl px-4 py-14">
	<div class="flex flex-wrap items-end justify-between gap-4">
		<div>
			<h2 class="text-2xl font-black tracking-tight text-slate-900">Kategori</h2>
			<p class="mt-1 text-sm text-slate-500">Pilih kategori yang sesuai dengan kebutuhanmu.</p>
		</div>
		<a href="<?= site_url('produk') ?>" class="text-sm font-bold text-indigo-600 hover:text-indigo-700">Lihat semua produk</a>
	</div>

	<?php if (empty($categories)): ?>
		<div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada kategori aktif.</div>
	<?php else: ?>
		<div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ($categories as $category): ?>
				<a href="<?= site_url('produk?kategori=' . urlencode($category->slug)) ?>" class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-indigo-200 hover:shadow-md">
					<p class="text-base font-bold text-slate-900"><?= html_escape($category->name) ?></p>
					<p class="mt-1 line-clamp-2 text-sm text-slate-500"><?= html_escape($category->description) ?></p>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>

<section class="mx-auto max-w-6xl px-4 pb-14">
	<div class="flex flex-wrap items-end justify-between gap-4">
		<div>
			<h2 class="text-2xl font-black tracking-tight text-slate-900">Produk Unggulan</h2>
			<p class="mt-1 text-sm text-slate-500">Pilihan yang paling cocok untuk memulai.</p>
		</div>
		<a href="<?= site_url('produk') ?>" class="text-sm font-bold text-indigo-600 hover:text-indigo-700">Semua produk</a>
	</div>

	<?php if (empty($featured)): ?>
		<div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada produk unggulan. Tandai produk sebagai unggulan dari halaman admin.</div>
	<?php else: ?>
		<div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
			<?php foreach ($featured as $product): ?>
				<?php $this->load->view('products/_card', array('product' => $product)); ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>

<section class="mx-auto max-w-6xl px-4 pb-16">
	<div class="grid gap-5 md:grid-cols-3">
		<div class="rounded-2xl border border-slate-200 bg-white p-6">
			<p class="text-sm font-black text-indigo-600">01</p>
			<h3 class="mt-3 font-bold text-slate-900">Pilih produk</h3>
			<p class="mt-2 text-sm leading-relaxed text-slate-500">Lihat detail, bandingkan harga, dan pilih ukuran yang stoknya tersedia.</p>
		</div>
		<div class="rounded-2xl border border-slate-200 bg-white p-6">
			<p class="text-sm font-black text-indigo-600">02</p>
			<h3 class="mt-3 font-bold text-slate-900">Isi keranjang</h3>
			<p class="mt-2 text-sm leading-relaxed text-slate-500">Atur jumlah sepatu yang ingin dipesan sebelum mengirim pesanan.</p>
		</div>
		<div class="rounded-2xl border border-slate-200 bg-white p-6">
			<p class="text-sm font-black text-indigo-600">03</p>
			<h3 class="mt-3 font-bold text-slate-900">Konfirmasi via WhatsApp</h3>
			<p class="mt-2 text-sm leading-relaxed text-slate-500">Detail pesanan otomatis terisi di WhatsApp untuk dikonfirmasi bersama admin.</p>
		</div>
	</div>
</section>
