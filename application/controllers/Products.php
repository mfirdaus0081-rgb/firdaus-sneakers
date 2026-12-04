<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Category_model');
		$this->load->model('Product_model');
	}

	public function index()
	{
		$page = (int) $this->input->get('page');
		$page = $page > 0 ? $page : 1;
		$limit = 12;

		$filters = array(
			'q' => trim((string) $this->input->get('q')),
			'category' => trim((string) $this->input->get('kategori')),
			'sort' => (string) $this->input->get('sort'),
		);

		if ( ! in_array($filters['sort'], array('newest', 'price_asc', 'price_desc'), TRUE))
		{
			$filters['sort'] = 'newest';
		}

		$total = $this->Product_model->countPublic($filters);
		$products = $this->Product_model->getPublicPaginated($filters, $limit, ($page - 1) * $limit);

		$this->load->library('pagination');
		$this->pagination->initialize(array(
			'base_url' => site_url('produk'),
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
			'full_tag_open' => '<nav class="mt-8 flex flex-wrap items-center justify-center gap-2">',
			'full_tag_close' => '</nav>',
		));

		$data['title'] = 'Produk';
		$data['products'] = $products;
		$data['categories'] = $this->Category_model->getActive();
		$data['filters'] = $filters;
		$data['total'] = $total;
		$data['pagination'] = $this->pagination->create_links();

		$this->Analytics_model->recordView('products', NULL, $this->visitorKey);

		$this->renderPublic('products/index', $data);
	}

	public function detail($slug = '')
	{
		$product = $this->Product_model->getBySlug($slug);

		if ( ! $product)
		{
			show_404();
		}

		$data['title'] = $product->name;
		$data['product'] = $product;
		$data['variants'] = $this->Product_model->getVariants($product->id);
		$data['related'] = $this->Product_model->getRelated($product->category_id, $product->id, 4);

		$this->Analytics_model->recordView('product', $product->id, $this->visitorKey);

		$this->renderPublic('products/detail', $data);
	}
}
