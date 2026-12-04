<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends Admin_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Product_model');
		$this->load->model('Category_model');
	}

	public function index()
	{
		$page = (int) $this->input->get('page');
		$page = $page > 0 ? $page : 1;
		$limit = 15;

		$filters = array(
			'q' => trim((string) $this->input->get('q')),
			'category' => trim((string) $this->input->get('kategori')),
			'status' => trim((string) $this->input->get('status')),
		);

		if ( ! in_array($filters['status'], array('', 'active', 'inactive'), TRUE))
		{
			$filters['status'] = '';
		}

		$total = $this->Product_model->countAdmin($filters);
		$products = $this->Product_model->getAdminPaginated($filters, $limit, ($page - 1) * $limit);

		$this->load->library('pagination');
		$this->pagination->initialize(array(
			'base_url' => site_url('admin/produk'),
			'total_rows' => $total,
			'per_page' => $limit,
			'use_page_numbers' => TRUE,
			'page_query_string' => TRUE,
			'query_string_segment' => 'page',
			'reuse_query_string' => TRUE,
			'cur_page' => $page,
			'first_link' => 'Awal',
			'last_link' => 'Akhir',
			'prev_link' => '&laquo;',
			'next_link' => '&raquo;',
			'attributes' => array('class' => 'inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-700 hover:border-indigo-300 hover:text-indigo-600'),
			'cur_tag_open' => '<span class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-indigo-600 px-3 text-sm font-semibold text-white">',
			'cur_tag_close' => '</span>',
			'full_tag_open' => '<nav class="mt-6 flex flex-wrap items-center justify-center gap-2">',
			'full_tag_close' => '</nav>',
		));

		$data['title'] = 'Produk';
		$data['products'] = $products;
		$data['categories'] = $this->Category_model->getAll();
		$data['filters'] = $filters;
		$data['total'] = $total;
		$data['pagination'] = $this->pagination->create_links();

		$this->renderAdmin('admin/products/index', $data);
	}

	public function create()
	{
		$this->saveProduct(NULL);
	}

	public function edit($id = 0)
	{
		$product = $this->Product_model->getById($id);

		if ( ! $product)
		{
			show_404();
		}

		$this->saveProduct($product);
	}

	public function delete($id = 0)
	{
		if ($this->input->method() !== 'post')
		{
			show_404();
		}

		$product = $this->Product_model->getById($id);

		if ( ! $product)
		{
			$this->session->set_flashdata('error', 'Produk tidak ditemukan.');
			redirect('admin/produk');
		}

		$this->Product_model->delete($product->id);
		$this->deleteImage($product->image);
		$this->session->set_flashdata('success', 'Produk berhasil dihapus.');

		redirect('admin/produk');
	}

	private function saveProduct($product = NULL)
	{
		$isEdit = $product !== NULL;

		$data['title'] = $isEdit ? 'Edit Produk' : 'Tambah Produk';
		$data['product'] = $product;
		$data['categories'] = $this->Category_model->getAll();
		$data['form_action'] = $isEdit ? site_url('admin/produk/edit/' . $product->id) : site_url('admin/produk/tambah');
		$data['variants'] = $isEdit ? $this->Product_model->getVariants($product->id) : array();
		$data['variant_error'] = '';
		$data['upload_error'] = '';
		$data['category_error'] = '';

		if ($this->input->method() !== 'post')
		{
			$this->renderAdmin('admin/products/form', $data);
			return;
		}

		$this->load->library('form_validation');
		$this->form_validation->set_rules('name', 'Nama produk', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('category_id', 'Kategori', 'trim|required|integer');
		$this->form_validation->set_rules('brand', 'Brand', 'trim|max_length[100]');
		$this->form_validation->set_rules('description', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('price', 'Harga', 'trim|required|integer|greater_than_equal_to[0]');

		$rawVariants = $this->input->post('variants');
		$data['variants'] = is_array($rawVariants) ? $rawVariants : array();

		list($variants, $variantError) = $this->collectVariants($rawVariants);
		$data['variant_error'] = $variantError;

		$category = $this->Category_model->getById((int) $this->input->post('category_id'));
		if ( ! $category)
		{
			$data['category_error'] = 'Kategori tidak valid.';
		}

		if ($this->form_validation->run() === FALSE || $variantError !== '' || ! $category)
		{
			$this->renderAdmin('admin/products/form', $data);
			return;
		}

		$image = $isEdit ? $product->image : NULL;
		$newImage = NULL;

		if ( ! empty($_FILES['image']['name']))
		{
			list($uploaded, $uploadError) = $this->uploadImage();

			if ($uploadError !== '')
			{
				$data['upload_error'] = $uploadError;
				$this->renderAdmin('admin/products/form', $data);
				return;
			}

			$newImage = $uploaded;
			$image = $uploaded;
		}

		$name = trim((string) $this->input->post('name'));
		$payload = array(
			'category_id' => (int) $this->input->post('category_id'),
			'name' => $name,
			'slug' => $this->Product_model->uniqueSlug($name, $isEdit ? $product->id : NULL),
			'brand' => trim((string) $this->input->post('brand')),
			'description' => trim((string) $this->input->post('description')),
			'price' => (int) $this->input->post('price'),
			'image' => $image,
			'is_active' => $this->input->post('is_active') ? 1 : 0,
			'is_featured' => $this->input->post('is_featured') ? 1 : 0,
		);

		if ($isEdit)
		{
			$success = $this->Product_model->update($product->id, $payload, $variants);

			if ($success)
			{
				if ($newImage !== NULL && ! empty($product->image) && $product->image !== $newImage)
				{
					$this->deleteImage($product->image);
				}

				$this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
				redirect('admin/produk');
			}
		}
		else
		{
			$productId = $this->Product_model->create($payload, $variants);

			if ($productId)
			{
				$this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
				redirect('admin/produk');
			}
		}

		if ($newImage !== NULL)
		{
			$this->deleteImage($newImage);
		}

		$data['error'] = 'Gagal menyimpan produk. Silakan coba lagi.';
		$this->renderAdmin('admin/products/form', $data);
	}

	/**
	 * Validasi dan bersihkan baris varian dari form.
	 */
	private function collectVariants($raw)
	{
		if ( ! is_array($raw))
		{
			return array(array(), 'Minimal satu ukuran harus diisi.');
		}

		$variants = array();
		$seen = array();
		$error = '';

		foreach ($raw as $row)
		{
			$size = is_array($row) && isset($row['size']) ? trim((string) $row['size']) : '';
			$stockRaw = is_array($row) && isset($row['stock']) ? trim((string) $row['stock']) : '';

			if ($size === '' && $stockRaw === '')
			{
				continue;
			}

			if ($size === '')
			{
				$error = 'Ukuran tidak boleh kosong.';
				continue;
			}

			if (mb_strlen($size) > 20)
			{
				$error = 'Ukuran maksimal 20 karakter.';
				continue;
			}

			if ($stockRaw === '' || ! preg_match('/^[0-9]+$/', $stockRaw))
			{
				$error = 'Stok harus berupa angka 0 atau lebih.';
				continue;
			}

			if (isset($seen[$size]))
			{
				$error = 'Ukuran tidak boleh duplikat.';
				continue;
			}

			$seen[$size] = TRUE;
			$variants[] = array('size' => $size, 'stock' => (int) $stockRaw);
		}

		if (empty($variants) && $error === '')
		{
			$error = 'Minimal satu ukuran harus diisi.';
		}

		return array($variants, $error);
	}

	private function uploadImage()
	{
		$config = array(
			'upload_path' => FCPATH . 'uploads/products/',
			'allowed_types' => 'jpg|jpeg|png|webp',
			'max_size' => 2048,
			'encrypt_name' => TRUE,
		);

		$this->load->library('upload', $config);

		if ( ! $this->upload->do_upload('image'))
		{
			return array(NULL, strip_tags($this->upload->display_errors('', '')));
		}

		$uploadData = $this->upload->data();
		return array($uploadData['file_name'], '');
	}

	private function deleteImage($image)
	{
		if (empty($image))
		{
			return;
		}

		$path = FCPATH . 'uploads/products/' . $image;

		if (is_file($path))
		{
			@unlink($path);
		}
	}
}
