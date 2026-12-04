<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends MY_Controller
{
	public function index()
	{
		$data['title'] = 'Tentang Kami';

		$this->Analytics_model->recordView('about', NULL, $this->visitorKey);

		$this->renderPublic('about/index', $data);
	}
}
