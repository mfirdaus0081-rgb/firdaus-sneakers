<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller
{
	public function index()
	{
		$this->load->model('Category_model');
		$this->load->model('Product_model');

		$data['title'] = 'Beranda';
		$data['categories'] = $this->Category_model->getActive();
		$data['featured'] = $this->Product_model->getFeatured(6);

		$this->Analytics_model->recordView('home', NULL, $this->visitorKey);

		$this->renderPublic('home/index', $data);
	}
}
