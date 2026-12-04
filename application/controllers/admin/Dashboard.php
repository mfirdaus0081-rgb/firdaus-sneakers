<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
	public function index()
	{
		$this->load->model('Product_model');
		$this->load->model('Category_model');

		$since30 = date('Y-m-d H:i:s', strtotime('-30 days'));
		$today = date('Y-m-d 00:00:00');

		$data['title'] = 'Dashboard';
		$data['visitors30'] = $this->Analytics_model->countUniqueVisitors($since30);
		$data['views30'] = $this->Analytics_model->countPageViews($since30);
		$data['visitorsToday'] = $this->Analytics_model->countUniqueVisitors($today);
		$data['viewsToday'] = $this->Analytics_model->countPageViews($today);
		$data['productCount'] = $this->Product_model->countAll();
		$data['activeProductCount'] = $this->Product_model->countAll(TRUE);
		$data['categoryCount'] = count($this->Category_model->getAll());
		$data['topProducts'] = $this->Analytics_model->topProducts($since30, 5);
		$data['lowStock'] = $this->Product_model->lowStock(3, 8);

		$this->renderAdmin('admin/dashboard/index', $data);
	}
}
