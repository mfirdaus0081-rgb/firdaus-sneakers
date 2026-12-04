<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model
{
	protected $table = 'products';

	/**
	 * Subquery total stok dipakai di list produk agar tidak N+1.
	 */
	private function stockSubquery()
	{
		return '(SELECT COALESCE(SUM(pv.stock), 0) FROM product_variants pv WHERE pv.product_id = products.id) AS total_stock';
	}

	private function applyPublicFilters($filters)
	{
		$this->db->where('products.is_active', 1)
			->where('categories.is_active', 1);

		if ( ! empty($filters['q']))
		{
			$q = $filters['q'];
			$this->db->group_start()
				->like('products.name', $q)
				->or_like('products.brand', $q)
				->group_end();
		}

		if ( ! empty($filters['category']))
		{
			$this->db->where('categories.slug', $filters['category']);
		}
	}

	private function applySort($sort)
	{
		switch ($sort)
		{
			case 'price_asc':
				$this->db->order_by('products.price', 'ASC');
				break;
			case 'price_desc':
				$this->db->order_by('products.price', 'DESC');
				break;
			default:
				$this->db->order_by('products.created_at', 'DESC');
		}
	}

	public function getPublicPaginated($filters, $limit, $offset)
	{
		$this->db->select('products.*, categories.name AS category_name, categories.slug AS category_slug, ' . $this->stockSubquery(), FALSE)
			->from('products')
			->join('categories', 'categories.id = products.category_id', 'left');

		$this->applyPublicFilters($filters);
		$this->applySort(isset($filters['sort']) ? $filters['sort'] : 'newest');
		$this->db->limit((int) $limit, (int) $offset);

		return $this->db->get()->result();
	}

	public function countPublic($filters)
	{
		$this->db->from('products')
			->join('categories', 'categories.id = products.category_id', 'left');

		$this->applyPublicFilters($filters);

		return (int) $this->db->count_all_results();
	}

	public function getFeatured($limit = 6)
	{
		$this->db->select('products.*, categories.name AS category_name, categories.slug AS category_slug, ' . $this->stockSubquery(), FALSE)
			->from('products')
			->join('categories', 'categories.id = products.category_id', 'left')
			->where('products.is_active', 1)
			->where('products.is_featured', 1)
			->where('categories.is_active', 1)
			->order_by('products.created_at', 'DESC')
			->limit((int) $limit);

		return $this->db->get()->result();
	}

	public function getBySlug($slug)
	{
		$this->db->select('products.*, categories.name AS category_name, categories.slug AS category_slug, ' . $this->stockSubquery(), FALSE)
			->from('products')
			->join('categories', 'categories.id = products.category_id', 'left')
			->where('products.slug', $slug)
			->where('products.is_active', 1)
			->where('categories.is_active', 1);

		return $this->db->get()->row();
	}

	public function getById($id)
	{
		$this->db->select('products.*, categories.name AS category_name, categories.slug AS category_slug, categories.is_active AS category_active, ' . $this->stockSubquery(), FALSE)
			->from('products')
			->join('categories', 'categories.id = products.category_id', 'left')
			->where('products.id', (int) $id);

		return $this->db->get()->row();
	}

	public function getRelated($categoryId, $excludeId, $limit = 4)
	{
		$this->db->select('products.*, categories.name AS category_name, categories.slug AS category_slug, ' . $this->stockSubquery(), FALSE)
			->from('products')
			->join('categories', 'categories.id = products.category_id', 'left')
			->where('products.is_active', 1)
			->where('categories.is_active', 1)
			->where('products.category_id', (int) $categoryId)
			->where('products.id !=', (int) $excludeId)
			->order_by('products.created_at', 'DESC')
			->limit((int) $limit);

		return $this->db->get()->result();
	}

	public function getAdminPaginated($filters, $limit, $offset)
	{
		$this->db->select('products.*, categories.name AS category_name, ' . $this->stockSubquery(), FALSE)
			->from('products')
			->join('categories', 'categories.id = products.category_id', 'left');

		$this->applyAdminFilters($filters);
		$this->db->order_by('products.created_at', 'DESC')
			->limit((int) $limit, (int) $offset);

		return $this->db->get()->result();
	}

	public function countAdmin($filters)
	{
		$this->db->from('products')
			->join('categories', 'categories.id = products.category_id', 'left');

		$this->applyAdminFilters($filters);

		return (int) $this->db->count_all_results();
	}

	private function applyAdminFilters($filters)
	{
		if ( ! empty($filters['q']))
		{
			$q = $filters['q'];
			$this->db->group_start()
				->like('products.name', $q)
				->or_like('products.brand', $q)
				->group_end();
		}

		if ( ! empty($filters['category']))
		{
			$this->db->where('categories.slug', $filters['category']);
		}

		if ( ! empty($filters['status']))
		{
			$this->db->where('products.is_active', $filters['status'] === 'active' ? 1 : 0);
		}
	}

	public function getVariants($productId)
	{
		return $this->db->where('product_id', (int) $productId)
			->order_by('id', 'ASC')
			->get('product_variants')
			->result();
	}

	public function getVariant($productId, $size)
	{
		return $this->db->where('product_id', (int) $productId)
			->where('size', $size)
			->get('product_variants')
			->row();
	}

	private function insertVariants($productId, $variants)
	{
		if (empty($variants))
		{
			return;
		}

		$rows = array();
		foreach ($variants as $variant)
		{
			$rows[] = array(
				'product_id' => (int) $productId,
				'size' => $variant['size'],
				'stock' => (int) $variant['stock'],
			);
		}

		$this->db->insert_batch('product_variants', $rows);
	}

	public function create($data, $variants)
	{
		$this->db->trans_start();
		$this->db->insert($this->table, $data);
		$productId = (int) $this->db->insert_id();
		$this->insertVariants($productId, $variants);
		$this->db->trans_complete();

		return $this->db->trans_status() ? $productId : FALSE;
	}

	public function update($id, $data, $variants)
	{
		$this->db->trans_start();
		$this->db->where('id', (int) $id)->update($this->table, $data);
		$this->db->where('product_id', (int) $id)->delete('product_variants');
		$this->insertVariants($id, $variants);
		$this->db->trans_complete();

		return $this->db->trans_status();
	}

	public function delete($id)
	{
		return $this->db->where('id', (int) $id)->delete($this->table);
	}

	public function countAll($activeOnly = FALSE)
	{
		if ($activeOnly)
		{
			$this->db->where('is_active', 1);
		}

		return (int) $this->db->count_all_results($this->table);
	}

	public function lowStock($threshold = 3, $limit = 8)
	{
		$this->db->select('products.id, products.name, products.slug, product_variants.size, product_variants.stock')
			->from('products')
			->join('product_variants', 'product_variants.product_id = products.id')
			->where('products.is_active', 1)
			->where('product_variants.stock <=', (int) $threshold)
			->order_by('product_variants.stock', 'ASC')
			->order_by('products.name', 'ASC')
			->limit((int) $limit);

		return $this->db->get()->result();
	}

	public function slugExists($slug, $exceptId = NULL)
	{
		$this->db->where('slug', $slug);

		if ($exceptId !== NULL)
		{
			$this->db->where('id !=', (int) $exceptId);
		}

		return $this->db->count_all_results($this->table) > 0;
	}

	/**
	 * Buat slug produk unik dari nama.
	 */
	public function uniqueSlug($name, $exceptId = NULL)
	{
		$base = url_title($name, 'dash', TRUE);
		$base = $base === '' ? 'produk' : $base;
		$slug = $base;
		$suffix = 2;

		while ($this->slugExists($slug, $exceptId))
		{
			$slug = $base . '-' . $suffix;
			$suffix++;
		}

		return $slug;
	}
}
