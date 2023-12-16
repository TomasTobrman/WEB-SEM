<?php

namespace Tirea\Controller;

class User extends \Tirea\Core\Controller
{
	public function index()
	{
		$roleid = $_SESSION['roleid'];

		if ($roleid >= 6) {
			header("location: " . URL . "auth/login?to=user", true, 301);
			return;
		}

		$this->render();
	}

	public function info()
	{
		$roleid = $_SESSION['roleid'];

		if ($roleid >= 6) {
			header('location: ' . URL . 'auth/login?to=user%20info', true, 301);
			return;
		}

		$userid = $_SESSION['userid'];
		$query_user = $this->db->select('user', [':id' => $userid]);

		if (is_null($query_user) || empty($query_user)) {
			header('location: ' . URL . 'problem/401/invalid_user_id', true, 401);
			return;
		}

		unset($query_user['id']);
		unset($query_user['password']);

		$query_role = $this->db->select('role', [':id' => $query_user['role_id']]);

		if (is_null($query_role) || empty($query_role)) {
			header('location: ' . URL . 'problem/500', true, 500);
			return;
		}

		$query_user['role'] = $query_role['label'];
		unset($query_user['role_id']);

		if (!is_null($query_user['photo'])) {
			$query_user['photo'] = "<img src='$query_user[photo]' alt='photo'/>";
		}

		$this->render(['info' => $query_user]);
	}

	public function orders()
	{
		$roleid = $_SESSION['roleid'];

		if ($roleid >= 6) {
			header('location: ' . URL . 'auth/login?to=user%20orders', true, 301);
			return;
		}

		$userid = $_SESSION['userid'];
		$query_pet = $this->db->select('pet', [':user_id' => $userid], false);

		$info = array();

		foreach ($query_pet as $pet) {
			$petid = $pet['id'];
			$petname = $pet['name'];

			$query_order = $this->db->select('client_order', [':pet_id' => $petid], false);

			foreach ($query_order as $order) {
				$serviceid = $order['service_id'];

				if ($serviceid !== NULL) {
					$query_service = $this->db->select('service', [':id' => $serviceid]);
					$order['service_id'] = $query_service['label'];
				}

				$employeeid = $order['user_id'];
				if ($employeeid !== NULL) {
					$query_user = $this->db->select('user', [':id' => $employeeid]);
					$order['user_id'] = $query_user['name'];
				}

				$order['pet'] = $order['pet_id'];
				unset($order['pet_id']);

				$order['employee'] = $order['user_id'];
				unset($order['user_id']);

				$order['service'] = $order['service_id'];
				unset($order['service_id']);

				$order['pet'] = $petname;
				$info = array_merge($info, [$order['id'] => $order]);
			}
		}

		$this->render(['info' => $info]);
	}

	public function pets()
	{
		$roleid = $_SESSION['roleid'];

		if ($roleid >= 6) {
			header('location: ' . URL . 'auth/login?to=user%20pets', true, 301);
			return;
		}

		$userid = $_SESSION['userid'];
		$query_pet = $this->db->select('pet', [':user_id' => $userid], false);
		foreach ($query_pet as &$pet) {
			unset($pet['user_id']);
			unset($pet['id']);
		}

		$this->render(['info' => $query_pet]);
	}

	public function shifts()
	{
		$roleid = $_SESSION['roleid'];

		if ($roleid >= 5) {
			header("location: " . URL . "auth/login?to=user%20shifts", true, 301);
			return;
		}

		$userid = $_SESSION['userid'];
		$query_pet = $this->db->select('shift', ['user_id' => $userid]);

		$this->render(['info' => $query_pet]);
	}
}
