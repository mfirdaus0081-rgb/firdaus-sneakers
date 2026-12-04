<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Format angka menjadi Rupiah tanpa desimal.
 */
function rupiah($amount)
{
	return 'Rp ' . number_format((int) $amount, 0, ',', '.');
}

/**
 * Normalisasi nomor WhatsApp Indonesia ke format 62xxxxxxxxxx.
 */
function normalize_phone($number)
{
	$digits = preg_replace('/\D+/', '', (string) $number);

	if ($digits === '')
	{
		return '';
	}

	if (strpos($digits, '0') === 0)
	{
		$digits = '62' . substr($digits, 1);
	}
	elseif (strpos($digits, '8') === 0)
	{
		$digits = '62' . $digits;
	}

	return $digits;
}

/**
 * Buat URL WhatsApp, opsional dengan pesan yang sudah di-encode.
 */
function wa_link($number, $text = '')
{
	$phone = normalize_phone($number);
	$url = 'https://wa.me/' . $phone;

	if ($text !== '')
	{
		$url .= '?text=' . rawurlencode($text);
	}

	return $url;
}

/**
 * Jumlah total qty item di keranjang session.
 */
function cart_count()
{
	$CI =& get_instance();
	$cart = $CI->session->userdata('cart');

	if ( ! is_array($cart))
	{
		return 0;
	}

	$count = 0;
	foreach ($cart as $item)
	{
		$count += isset($item['qty']) ? (int) $item['qty'] : 0;
	}

	return $count;
}

/**
 * Cek apakah path saat ini cocok untuk menandai menu aktif.
 */
function nav_is_active($path, $exact = FALSE)
{
	$current = trim(uri_string(), '/');
	$path = trim($path, '/');

	if ($exact)
	{
		return $current === $path;
	}

	if ($path === '')
	{
		return $current === '';
	}

	return $current === $path || strpos($current, $path . '/') === 0;
}

/**
 * Potong teks panjang untuk preview.
 */
function excerpt($text, $limit = 120)
{
	$text = trim(strip_tags((string) $text));

	if (mb_strlen($text) <= $limit)
	{
		return $text;
	}

	return mb_substr($text, 0, $limit) . '...';
}

/**
 * URL gambar produk, kosong jika belum ada gambar.
 */
function product_image_url($image)
{
	return empty($image) ? '' : base_url('uploads/products/' . $image);
}
