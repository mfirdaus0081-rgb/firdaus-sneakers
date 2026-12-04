<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model
{
	protected $table = 'categories';

	public function getAll()
	{
		return $this->db->order_by('name', 'ASC')->get($this->table)->result();
	}

	public function getActive()
	{
		return $this->db->where('is_active', 1)->order_by('name', 'ASC')->get($this->table)->result();
	}

	public function getById($id)
	{
		return $this->db->where('id', (int) $id)->get($this->table)->row();
	}

	public function getBySlug($slug)
	{
		return $this->db->where('slug', $slug)->get($this->table)->row();
	}

	public function getWithProductCount()
	{
		$this->db->select('categories.*, COUNT(products.id) AS product_count', FALSE)
			->from('categories')
			->join('products', 'products.category_id = categories.id', 'left')
			->group_by('categories.id, categories.name, categories.slug, categories.description, categories.is_active, categories.created_at, categories.updated_at')
			->order_by('categories.name', 'ASC');

		return $this->db->get()->result();
	}

	public function create($data)
	{
		return $this->db->insert($this->table, $data);
	}

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update($this->table, $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', (int) $id)->delete($this->table);
	}

	public function countProducts($id)
	{
		return (int) $this->db->where('category_id', (int) $id)->count_all_results('products');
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
	 * Buat slug unik dari nama kategori.
	 */
	public function uniqueSlug($name, $exceptId = NULL)
	{
		$base = url_title($name, 'dash', TRUE);
		$base = $base === '' ? 'kategori' : $base;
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
