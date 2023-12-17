<?php

namespace Tirea\Controller;

// authentication pages
class Auth extends \Tirea\Core\Controller
{
	// forgot password (not implemented)
	public function forgot()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$this->render();
			return;
		}

		header("location: " . URL . "");
	}

	// login page
	public function login()
	{
		// what page to redirect to after login
		$destination = "";

		if (array_key_exists('to', $_GET)) {
			$destination = urldecode($_GET['to']);
			$destination = str_replace(" ", "/", $destination);
		}

		if ($_SESSION['userid'] !== 0) {
			header("location: " . URL . "$destination", true, 301);
			return;
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$this->render();
			return;
		}

		$email = $_POST['email'];
		$password = $_POST['password'];

		$query = $this->db->select('user', [':email' => $email]);

		if (!$query) {
			header("location: " . URL . "auth/login");
			return;
		}

		if (!password_verify($password, $query['password'])) {
			header("location: " . URL . "auth/login", true, 301);
			return;
		}

		$_SESSION["userid"] = $query['id'];
		$_SESSION["roleid"] = $query['role_id'];

		header("location: " . URL . "$destination");
	}

	// register page
	public function signup()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$this->render();
			return;
		}

		$_POST['password'] = password_hash($_POST['password'], PASSWORD_BCRYPT);

		$this->db->insert('user', $_POST);
		header("location: " . URL . "auth/login", true, 301);
	}

	// logout
	public function logout()
	{
		$_SESSION["userid"] = 0;
		$_SESSION["roleid"] = 6;
		header("location: " . URL);
	}
}
