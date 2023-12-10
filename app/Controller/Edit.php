<?php

namespace Tirea\Controller;

class Edit extends \Tirea\Core\Controller
{
	public function pets()
	{
		$query = $this->db->select("pet", "*");
		$this->render(['info' => $query]);
	}

	public function users()
	{
		$query = $this->db->select("user", "*");
		$this->render(['info' => $query]);
	}

	public function orders()
	{
		$query = $this->db->select("client_order", "*");
		$this->render(['info' => $query]);
	}

	public function shifts()
	{
		$query = $this->db->select("shift", "*");
		$this->render(['info' => $query]);
	}

	public function services()
	{
		$query = $this->db->select("service", "*");
		$this->render(['info' => $query]);
	}

	public function roles()
	{
		$query = $this->db->select("role", "*");
		$this->render(['info' => $query]);
	}
}
