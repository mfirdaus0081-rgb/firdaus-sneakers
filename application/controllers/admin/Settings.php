<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends Admin_Controller
{
	public function index()
	{
		$this->load->library('form_validation');

		$data['title'] = 'Pengaturan Toko';
		$data['phone_error'] = '';

		if ($this->input->method() === 'post')
		{
			$this->form_validation->set_rules('store_name', 'Nama toko', 'trim|required|max_length[150]');
			$this->form_validation->set_rules('tagline', 'Tagline', 'trim|max_length[200]');
			$this->form_validation->set_rules('whatsapp_number', 'Nomor WhatsApp', 'trim|required|max_length[20]');
			$this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[150]');
			$this->form_validation->set_rules('address', 'Alamat', 'trim|max_length[500]');
			$this->form_validation->set_rules('instagram', 'Instagram', 'trim|max_length[100]');
			$this->form_validation->set_rules('about_text', 'Tentang toko', 'trim|max_length[3000]');

			$phone = normalize_phone((string) $this->input->post('whatsapp_number'));

			if ( ! preg_match('/^62[0-9]{8,13}$/', $phone))
			{
				$data['phone_error'] = 'Masukkan nomor WhatsApp yang valid, misalnya 081234567890.';
			}

			if ($this->form_validation->run() !== FALSE && $data['phone_error'] === '')
			{
				$payload = array(
					'store_name' => trim((string) $this->input->post('store_name')),
					'tagline' => trim((string) $this->input->post('tagline')),
					'whatsapp_number' => $phone,
					'email' => trim((string) $this->input->post('email')),
					'address' => trim((string) $this->input->post('address')),
					'instagram' => trim((string) $this->input->post('instagram')),
					'about_text' => trim((string) $this->input->post('about_text')),
				);

				if ($this->Setting_model->update($payload))
				{
					$this->session->set_flashdata('success', 'Pengaturan toko berhasil disimpan.');
					redirect('admin/pengaturan');
				}

				$data['error'] = 'Gagal menyimpan pengaturan. Silakan coba lagi.';
			}
		}

		$this->renderAdmin('admin/settings/index', $data);
	}
}
