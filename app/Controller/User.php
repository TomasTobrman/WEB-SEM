<?php

namespace Tirea\Controller;

class User extends \Tirea\Core\Controller
{
	public function index()
	{
		$roleid = $_SESSION['roleid'];

		if ($roleid >= 6) {
			header("location: " . URL . "auth/login?to=user");
			return;
		}

		$this->render();
	}

	public function info()
	{
		$roleid = $_SESSION['roleid'];

		if ($roleid >= 6) {
			header("location: " . URL . "auth/login?to=user%20info");
			return;
		}

		$userid = $_SESSION['userid'];
		$query = $this->db->select("user", "*", "id = $userid");

		if (!array_key_exists(0, $query)) {
			header("location: " . URL . "problem/401/invalid_user_id");
			return;
		}

		$info = $query[0];
		$this->render(['info' => $info]);
	}

	public function orders()
	{
		$roleid = $_SESSION['roleid'];

		if ($roleid >= 6) {
			header("location: " . URL . "auth/login?to=user%20orders");
			return;
		}

		$userid = $_SESSION['userid'];
		$query_pet = $this->db->select('pet', 'id, name', "user = $userid");

		$info = array();

		foreach ($query_pet as $pet) {
			$petid = $pet['id'];
			$petname = $pet['name'];

			$query_order = $this->db->select('client_order', 'id, time, pet, service', "pet = $petid");

			foreach ($query_order as $order) {
				$serviceid = $order['service'];
				if ($serviceid !== NULL) {
					$query_service = $this->db->select('service', 'label', "id = $serviceid");
					$order['service'] = $query_service[0]['label'];
				}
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
			header("location: " . URL . "auth/login?to=user%20pets");
			return;
		}

		$userid = $_SESSION['userid'];
		$query_pet = $this->db->select('pet', 'name, date_in, date_out', "user = $userid");

		$this->render(['info' => $query_pet]);
	}

	public function shifts()
	{
		$roleid = $_SESSION['roleid'];

		if ($roleid >= 5) {
			header("location: " . URL . "auth/login?to=user%20shifts");
			return;
		}

		$userid = $_SESSION['userid'];
		$query_pet = $this->db->select('shift', 'start, end', "user = $userid");

		$this->render(['info' => $query_pet]);
	}
}
