<?php

namespace Tirea\Controller;

class Order extends \Tirea\Core\Controller
{
	public function index()
	{
		if (!array_key_exists('userid', $_SESSION) or $_SESSION['userid'] <= 0) {
			header('location: ' . URL . 'auth/login?to=order');
			return;
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$query = $this->db->select('service', '*');

			usort($query, function ($a, $b) {
				return strcmp($a['label'], $b['label']);
			});

			$this->render(['services' => $query]);
			return;
		}

		$petname = $_POST['petname'];
		$userid = $_SESSION['userid'];
		$query = $this->db->select('pet', 'id', "name = '$petname' AND user = $userid");

		if (!array_key_exists(0, $query)) {
			$datein = $_POST['datein'];
			$dateout = $_POST['dateout'];

			$data = [
				'name' => $petname,
				'date_in' => $datein,
				'date_out' => $dateout,
				'user' => $userid,
			];

			$this->db->insert('pet', $data);
			$query = $this->db->select('pet', 'id', "name = '$petname' AND user = $userid");
		}

		$data = ['pet' => $query[0]['id']];

		if (array_key_exists('service', $_POST)) {
			foreach ($_POST['service'] as $service) {
				$this->db->insert('client_order', array_merge($data, ['service' => $service]));
			}
		} else {
			$this->db->insert('client_order', $data);
		}

		header('location: ' . URL . "order/confirmation");
	}

	public function confirmation()
	{
		if (!array_key_exists('userid', $_SESSION) or $_SESSION['userid'] <= 0) {
			header('location: ' . URL . 'auth/login?to=order');
			return;
		}

		$this->render();
	}
}
