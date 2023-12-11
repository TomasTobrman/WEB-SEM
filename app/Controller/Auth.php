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
		$destination = "";

		if (array_key_exists('to', $_GET)) {
			$destination = urldecode($_GET['to']);
			$destination = str_replace(" ", "/", $destination);
		}

		if ($_SESSION['userid'] !== 0) {
			header("location: " . URL . "$destination");
			return;
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$this->render();
			return;
		}

		$email = $_POST['email'];
		$password = $_POST['password'];

		$query = $this->db->select('user', 'id, email, password, role', "email = '$email'");

		if (!array_key_exists(0, $query)) {
			header("location: " . URL . "auth/login");
			return;
		}

		if (!password_verify($password, $query[0]['password'])) {
			header("location: " . URL . "auth/login");
			return;
		}

		$_SESSION["userid"] = $query[0]['id'];
		$_SESSION["roleid"] = $query[0]['role'];

		header("location: " . URL . "$destination");
	}

	public function signup()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$this->render();
			return;
		}

		$_POST['password'] = password_hash($_POST['password'], PASSWORD_BCRYPT);

		$this->db->insert('user', $_POST);
		header("location: " . URL . "auth/login");
	}

	public function logout()
	{
		$_SESSION["userid"] = 0;
		$_SESSION["roleid"] = 6;
		header("location: " . URL);
	}
}
