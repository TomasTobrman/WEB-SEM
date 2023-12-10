<?php

namespace Tirea\Controller;

class Auth extends \Tirea\Core\Controller
{
	public function forgot()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$this->render();
			return;
		}

		header("location: " . URL . "");
	}

	public function login()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$this->render();
			return;
		}

		$email = $_POST['email'];
		$password = $_POST['password'];

		$query = $this->db->select('user', 'email, password', "email = '$email'");

		if (!array_key_exists(0, $query)) {
			header("location: " . URL . "auth/login");
			return;
		}

		if (strcmp($query[0]['password'], $password) !== 0) {
			header("location: " . URL . "auth/login");
			return;
		}

		header("location: " . URL . "");
	}

	public function signup()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$this->render();
			return;
		}

		$this->db->insert('user', $_POST);
		header("location: " . URL . "auth/login");
	}
}
