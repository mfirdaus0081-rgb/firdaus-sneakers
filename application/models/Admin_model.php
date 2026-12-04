<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model
{
	public function findByEmail($email)
	{
		return $this->db->where('email', $email)->get('admins')->row();
	}

	public function recordAttempt($email, $ipAddress, $successful)
	{
		return $this->db->insert('login_attempts', array(
			'email' => $email,
			'ip_address' => $ipAddress,
			'was_successful' => $successful ? 1 : 0,
			'attempted_at' => date('Y-m-d H:i:s'),
		));
	}

	public function countRecentFailures($email, $ipAddress, $since)
	{
		$this->db->where('was_successful', 0)
			->where('attempted_at >=', $since)
			->group_start()
				->where('email', $email)
				->or_where('ip_address', $ipAddress)
			->group_end();

		return (int) $this->db->count_all_results('login_attempts');
	}

	public function clearOldAttempts($before)
	{
		return $this->db->where('attempted_at <', $before)->delete('login_attempts');
	}
}
