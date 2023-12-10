<?php

namespace Tirea\Controller;

class User extends \Tirea\Core\Controller
{
	public function info($user_id)
	{
		if (!is_numeric($user_id)) {
			header("location: " . URL . "problem/401/invalid_user_id");
			die();
		}

		$query = $this->db->select("user", "*", "id = $user_id");

		if (!array_key_exists(0, $query)) {
			header("location: " . URL . "problem/401/invalid_user_id");
			die();
		}

		$info = $query[0];
		$this->render(['info' => $info]);
	}
}
