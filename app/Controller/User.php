<?php

namespace Tirea\Controller;

class User extends \Tirea\Core\Controller
{
	public function info()
	{
		$roles = $this->db->select("Role", "label");
		$this->render(['roles' => $roles]);
	}
}
