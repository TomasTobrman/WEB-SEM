<?php

namespace Tirea\Controller;

/**
 * Order Controller
 * @extends \Tirea\Core\Controller
 */
class Order extends \Tirea\Core\Controller
{
	/** Page for making and processing an order */
	public function index()
	{
		if (!array_key_exists('userid', $_SESSION) or $_SESSION['userid'] <= 0) {
			header('location: ' . URL . 'auth/login?to=order', true, 301);
			return;
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$query = $this->db->select('service');

			usort($query, function ($a, $b) {
				return strcmp($a['label'], $b['label']);
			});

			$this->render(['services' => $query]);
			return;
		}

		$petname = $_POST['petname'];
		$userid = $_SESSION['userid'];
		$query = $this->db->select('pet', [':name' => $petname, ':user' => $userid]);

		if (!$query) {
			$datein = $_POST['datein'];
			$dateout = $_POST['dateout'];

			$data = [
				'name' => $petname,
				'date_in' => $datein,
				'date_out' => $dateout,
				'user_id' => $userid,
			];

			$this->db->insert('pet', $data);
			$query = $this->db->select('pet', [':name' => $petname, ':user' => $userid]);
		}

		$data = ['pet_id' => $query['id']];

		if (array_key_exists('service', $_POST)) {
			foreach ($_POST['service'] as $service) {
				$this->db->insert('client_order', array_merge($data, ['service_id' => $service]));
			}
		} else {
			$this->db->insert('client_order', $data);
		}

		header('location: ' . URL . "order/confirmation", true, 301);
	}

	/** Order confirmation */
	public function confirmation()
	{
		// FIX: check order
		if (!array_key_exists('userid', $_SESSION) or $_SESSION['userid'] <= 0) {
			header('location: ' . URL . 'auth/login?to=order', true, 301);
			return;
		}

		$this->render();
	}
}
