<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends Admin_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Category_model');
	}

	public function index()
	{
		$data['title'] = 'Kategori';
		$data['categories'] = $this->Category_model->getWithProductCount();

		$this->renderAdmin('admin/categories/index', $data);
	}

	public function create()
	{
		$this->saveCategory(NULL);
	}

	public function edit($id = 0)
	{
		$category = $this->Category_model->getById($id);

		if ( ! $category)
		{
			show_404();
		}

		$this->saveCategory($category);
	}

	public function delete($id = 0)
	{
		if ($this->input->method() !== 'post')
		{
			show_404();
		}

		$category = $this->Category_model->getById($id);

		if ( ! $category)
		{
			$this->session->set_flashdata('error', 'Kategori tidak ditemukan.');
			redirect('admin/kategori');
		}

		if ($this->Category_model->countProducts($id) > 0)
		{
			$this->session->set_flashdata('error', 'Kategori masih memiliki produk. Pindahkan atau hapus produk terlebih dahulu.');
			redirect('admin/kategori');
		}

		$this->Category_model->delete($id);
		$this->session->set_flashdata('success', 'Kategori berhasil dihapus.');

		redirect('admin/kategori');
	}

	private function saveCategory($category = NULL)
	{
		$isEdit = $category !== NULL;

		$data['title'] = $isEdit ? 'Edit Kategori' : 'Tambah Kategori';
		$data['category'] = $category;
		$data['form_action'] = $isEdit ? site_url('admin/kategori/edit/' . $category->id) : site_url('admin/kategori/tambah');
		$data['is_active'] = $isEdit ? (bool) $category->is_active : TRUE;

		if ($this->input->method() !== 'post')
		{
			$this->renderAdmin('admin/categories/form', $data);
			return;
		}

		$this->load->library('form_validation');
		$this->form_validation->set_rules('name', 'Nama kategori', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('description', 'Deskripsi', 'trim|max_length[1000]');

		$data['is_active'] = (bool) $this->input->post('is_active');

		if ($this->form_validation->run() === FALSE)
		{
			$this->renderAdmin('admin/categories/form', $data);
			return;
		}

		$name = trim((string) $this->input->post('name'));
		$payload = array(
			'name' => $name,
			'slug' => $this->Category_model->uniqueSlug($name, $isEdit ? $category->id : NULL),
			'description' => trim((string) $this->input->post('description')),
			'is_active' => $this->input->post('is_active') ? 1 : 0,
		);

		if ($isEdit)
		{
			$this->Category_model->update($category->id, $payload);
			$this->session->set_flashdata('success', 'Kategori berhasil diperbarui.');
		}
		else
		{
			$this->Category_model->create($payload);
			$this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
		}

		redirect('admin/kategori');
	}
}
