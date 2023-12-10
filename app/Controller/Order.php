<?php

namespace Tirea\Controller;

class Order extends \Tirea\Core\Controller
{
	public function index()
	{
		$query = $this->db->select('service', '*');

		usort($query, function ($a, $b) {
			return strcmp($a['label'], $b['label']);
		});

		$this->render(['services' => $query]);
	}
}
