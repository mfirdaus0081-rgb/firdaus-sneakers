<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base controller publik.
 * Menyiapkan pengaturan toko dan token pengunjung untuk analytics.
 */
class MY_Controller extends CI_Controller
{
	protected $settings;
	protected $visitorKey;

	public function __construct()
	{
		parent::__construct();

		$this->load->model('Setting_model');
		$this->load->model('Analytics_model');
		$this->settings = $this->Setting_model->get();

		$visitorToken = $this->session->userdata('visitor_token');
		if (empty($visitorToken))
		{
			$visitorToken = bin2hex(random_bytes(16));
			$this->session->set_userdata('visitor_token', $visitorToken);
		}
		$this->visitorKey = hash('sha256', $visitorToken);
	}

	protected function renderPublic($view, $data = array())
	{
		$data['settings'] = $this->settings;
		$data['title'] = isset($data['title']) ? $data['title'] : $this->settings->store_name;

		$this->load->view('layouts/public_header', $data);
		$this->load->view($view, $data);
		$this->load->view('layouts/public_footer', $data);
	}

	protected function renderAdmin($view, $data = array())
	{
		$data['settings'] = $this->settings;
		$data['title'] = isset($data['title']) ? $data['title'] : 'Admin';

		$this->load->view('layouts/admin_header', $data);
		$this->load->view($view, $data);
		$this->load->view('layouts/admin_footer', $data);
	}
}

/**
 * Base controller admin. Semua controller admin selain Auth mewarisi class ini.
 */
class Admin_Controller extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

		if ( ! $this->session->userdata('admin'))
		{
			$this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
			redirect('admin/login');
		}
	}
}
