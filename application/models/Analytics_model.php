<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analytics_model extends CI_Model
{
	public function recordView($page, $entityId = NULL, $visitorKey = NULL)
	{
		if (empty($visitorKey))
		{
			return FALSE;
		}

		return $this->db->insert('page_views', array(
			'page' => $page,
			'entity_id' => $entityId === NULL ? NULL : (int) $entityId,
			'visitor_key' => $visitorKey,
			'viewed_at' => date('Y-m-d H:i:s'),
		));
	}

	public function countUniqueVisitors($since)
	{
		$row = $this->db->select('COUNT(DISTINCT visitor_key) AS total', FALSE)
			->where('viewed_at >=', $since)
			->get('page_views')
			->row();

		return $row ? (int) $row->total : 0;
	}

	public function countPageViews($since)
	{
		return (int) $this->db->where('viewed_at >=', $since)->count_all_results('page_views');
	}

	public function topProducts($since, $limit = 5)
	{
		$this->db->select('products.id, products.name, products.slug, COUNT(page_views.id) AS views', FALSE)
			->from('page_views')
			->join('products', 'products.id = page_views.entity_id')
			->where('page_views.page', 'product')
			->where('page_views.viewed_at >=', $since)
			->group_by('products.id, products.name, products.slug')
			->order_by('views', 'DESC')
			->limit((int) $limit);

		return $this->db->get()->result();
	}
}
