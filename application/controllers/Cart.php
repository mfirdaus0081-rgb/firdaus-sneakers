<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Product_model');
	}

	public function index()
	{
		$cart = $this->cartData();

		$data['title'] = 'Keranjang';
		$data['cart_items'] = $cart['items'];
		$data['cart_total'] = $cart['total'];

		$this->Analytics_model->recordView('cart', NULL, $this->visitorKey);

		$this->renderPublic('cart/index', $data);
	}

	public function add()
	{
		$this->requirePost();

		$productId = (int) $this->input->post('product_id');
		$size = trim((string) $this->input->post('size'));
		$qty = (int) $this->input->post('qty');
		$qty = $qty > 0 ? $qty : 1;

		$product = $this->Product_model->getById($productId);

		if ( ! $product || (int) $product->is_active !== 1)
		{
			$this->flashError('Produk tidak tersedia.');
			redirect('keranjang');
		}

		$variant = $this->Product_model->getVariant($productId, $size);

		if ( ! $variant || (int) $variant->stock < 1)
		{
			$this->flashError('Ukuran yang dipilih sedang tidak tersedia.');
			redirect('keranjang');
		}

		$qty = min($qty, (int) $variant->stock);
		$key = $productId . ':' . $size;
		$cart = $this->getCart();
		$currentQty = isset($cart[$key]['qty']) ? (int) $cart[$key]['qty'] : 0;
		$newQty = min($currentQty + $qty, (int) $variant->stock);

		if ($newQty === $currentQty)
		{
			$this->session->set_flashdata('info', 'Jumlah di keranjang sudah mencapai batas stok.');
			redirect('keranjang');
		}

		$cart[$key] = array(
			'product_id' => $productId,
			'size' => $size,
			'qty' => $newQty,
		);
		$this->session->set_userdata('cart', $cart);
		$this->session->set_flashdata('success', 'Produk ditambahkan ke keranjang.');

		redirect('keranjang');
	}

	public function update()
	{
		$this->requirePost();

		$key = (string) $this->input->post('key');
		$qty = (int) $this->input->post('qty');
		$cart = $this->getCart();

		if ( ! isset($cart[$key]))
		{
			$this->flashError('Item keranjang tidak ditemukan.');
			redirect('keranjang');
		}

		if ($qty < 1)
		{
			unset($cart[$key]);
			$this->session->set_userdata('cart', $cart);
			$this->session->set_flashdata('success', 'Item dihapus dari keranjang.');
			redirect('keranjang');
		}

		$productId = (int) $cart[$key]['product_id'];
		$variant = $this->Product_model->getVariant($productId, $cart[$key]['size']);

		if ( ! $variant)
		{
			unset($cart[$key]);
			$this->session->set_userdata('cart', $cart);
			$this->flashError('Ukuran produk sudah tidak tersedia dan item dihapus.');
			redirect('keranjang');
		}

		$cart[$key]['qty'] = min($qty, (int) $variant->stock);
		$this->session->set_userdata('cart', $cart);
		$this->session->set_flashdata('success', 'Jumlah item diperbarui.');

		redirect('keranjang');
	}

	public function remove()
	{
		$this->requirePost();

		$key = (string) $this->input->post('key');
		$cart = $this->getCart();

		if (isset($cart[$key]))
		{
			unset($cart[$key]);
			$this->session->set_userdata('cart', $cart);
			$this->session->set_flashdata('success', 'Item dihapus dari keranjang.');
		}

		redirect('keranjang');
	}

	public function checkout()
	{
		$this->requirePost();

		$cart = $this->cartData();

		if (empty($cart['items']))
		{
			$this->flashError('Keranjang masih kosong.');
			redirect('keranjang');
		}

		$this->load->library('form_validation');
		$this->form_validation->set_rules('customer_name', 'Nama', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('customer_phone', 'Nomor WhatsApp', 'trim|required|max_length[20]|regex_match[/^[0-9+\-\s()]{8,20}$/]');
		$this->form_validation->set_rules('customer_address', 'Alamat', 'trim|required|max_length[500]');
		$this->form_validation->set_rules('notes', 'Catatan', 'trim|max_length[500]');

		if ($this->form_validation->run() === FALSE)
		{
			$data['title'] = 'Keranjang';
			$data['cart_items'] = $cart['items'];
			$data['cart_total'] = $cart['total'];

			$this->renderPublic('cart/index', $data);
			return;
		}

		$phone = normalize_phone($this->settings->whatsapp_number);

		if ( ! preg_match('/^62[0-9]{8,13}$/', $phone))
		{
			$this->flashError('Nomor WhatsApp toko belum diatur dengan benar.');
			redirect('keranjang');
		}

		$message = $this->buildOrderMessage($cart['items'], $cart['total']);
		$this->session->unset_userdata('cart');

		redirect(wa_link($phone, $message));
	}

	/**
	 * Ambil item keranjang dari session, sinkronkan dengan produk dan stok terbaru.
	 */
	private function cartData()
	{
		$cart = $this->getCart();
		$items = array();
		$total = 0;
		$changed = FALSE;

		foreach ($cart as $key => $item)
		{
			$product = $this->Product_model->getById((int) $item['product_id']);

			if ( ! $product || (int) $product->is_active !== 1 || (int) $product->category_active !== 1)
			{
				unset($cart[$key]);
				$changed = TRUE;
				continue;
			}

			$variant = $this->Product_model->getVariant($product->id, $item['size']);

			if ( ! $variant || (int) $variant->stock < 1)
			{
				unset($cart[$key]);
				$changed = TRUE;
				continue;
			}

			$qty = max(1, min((int) $item['qty'], (int) $variant->stock));

			if ($qty !== (int) $item['qty'])
			{
				$cart[$key]['qty'] = $qty;
				$changed = TRUE;
			}

			$subtotal = (int) $product->price * $qty;
			$total += $subtotal;

			$items[] = array(
				'key' => $key,
				'product' => $product,
				'size' => $item['size'],
				'qty' => $qty,
				'stock' => (int) $variant->stock,
				'subtotal' => $subtotal,
			);
		}

		if ($changed)
		{
			$this->session->set_userdata('cart', $cart);
		}

		return array('items' => $items, 'total' => $total);
	}

	private function buildOrderMessage($items, $total)
	{
		$lines = array(
			'Halo ' . $this->settings->store_name . ', saya ingin memesan:',
			'',
		);

		$number = 1;
		foreach ($items as $item)
		{
			$lines[] = $number . '. ' . $item['product']->name . ' - Ukuran ' . $item['size'] . ' x' . $item['qty'] . ' - ' . rupiah($item['subtotal']);
			$number++;
		}

		$lines[] = '';
		$lines[] = 'Total: ' . rupiah($total);
		$lines[] = '';
		$lines[] = 'Nama: ' . $this->input->post('customer_name');
		$lines[] = 'No. HP: ' . $this->input->post('customer_phone');
		$lines[] = 'Alamat: ' . $this->input->post('customer_address');

		$notes = trim((string) $this->input->post('notes'));
		if ($notes !== '')
		{
			$lines[] = 'Catatan: ' . $notes;
		}

		$lines[] = '';
		$lines[] = 'Terima kasih.';

		return implode("\n", $lines);
	}

	private function getCart()
	{
		$cart = $this->session->userdata('cart');
		return is_array($cart) ? $cart : array();
	}

	private function requirePost()
	{
		if ($this->input->method() !== 'post')
		{
			show_404();
		}
	}

	private function flashError($message)
	{
		$this->session->set_flashdata('error', $message);
	}
}
