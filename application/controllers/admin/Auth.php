<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
	public function login()
	{
		if ($this->session->userdata('admin'))
		{
			redirect('admin');
		}

		$this->load->library('form_validation');
		$this->load->model('Admin_model');

		$error = '';

		if ($this->input->method() === 'post')
		{
			$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
			$this->form_validation->set_rules('password', 'Password', 'required');

			if ($this->form_validation->run() !== FALSE)
			{
				$email = strtolower(trim((string) $this->input->post('email')));
				$ipAddress = $this->input->ip_address();
				$since = date('Y-m-d H:i:s', time() - 900);

				$this->Admin_model->clearOldAttempts(date('Y-m-d H:i:s', time() - 86400));

				if ($this->Admin_model->countRecentFailures($email, $ipAddress, $since) >= 5)
				{
					$error = 'Terlalu banyak percobaan login. Coba lagi dalam 15 menit.';
				}
				else
				{
					$admin = $this->Admin_model->findByEmail($email);

					if ($admin && password_verify((string) $this->input->post('password'), $admin->password_hash))
					{
						$this->Admin_model->recordAttempt($email, $ipAddress, TRUE);
						$this->session->set_userdata('admin', array(
							'id' => (int) $admin->id,
							'name' => $admin->name,
							'email' => $admin->email,
						));
						$this->session->sess_regenerate(TRUE);
						redirect('admin');
					}

					$this->Admin_model->recordAttempt($email, $ipAddress, FALSE);
					$error = 'Email atau password salah.';
				}
			}
		}

		$data['title'] = 'Login Admin';
		$data['error'] = $error;
		$data['settings'] = $this->settings;

		$this->load->view('admin/auth/login', $data);
	}

	public function logout()
	{
		if ($this->input->method() !== 'post')
		{
			show_404();
		}

		$this->session->unset_userdata('admin');
		$this->session->sess_regenerate(TRUE);
		$this->session->set_flashdata('success', 'Anda berhasil logout.');

		redirect('admin/login');
	}
}
