<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model
{
	protected $table = 'store_settings';

	public function get()
	{
		$row = $this->db->where('id', 1)->get($this->table)->row();

		if ($row)
		{
			return $row;
		}

		// Default agar halaman tetap bisa dirender sebelum seed dijalankan.
		return (object) array(
			'id' => 1,
			'store_name' => 'FIRDAUS-SNEAKERS',
			'tagline' => 'Sepatu pria pilihan untuk gaya sehari-hari.',
			'whatsapp_number' => '',
			'email' => '',
			'address' => '',
			'instagram' => '',
			'about_text' => '',
		);
	}

	public function update($data)
	{
		$exists = $this->db->where('id', 1)->count_all_results($this->table) > 0;

		if ($exists)
		{
			return $this->db->where('id', 1)->update($this->table, $data);
		}

		$data['id'] = 1;
		return $this->db->insert($this->table, $data);
	}
}
