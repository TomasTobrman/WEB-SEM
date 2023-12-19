<?php

namespace Tirea\Controller;

/**
 * User's info Controller
 * @extends \Tirea\Core\Controller
 */
class User extends \Tirea\Core\Controller
{
	/** Panel with links to info pages for the user */
	public function index()
	{
		$roleid = $_SESSION['roleid'];

		if ($roleid >= 6) {
			header("location: " . URL . "auth/login?to=user", true, 301);
			return;
		}

		$this->render();
	}

	/** Info about the user */
	public function info()
	{
		if (!array_key_exists('roleid', $_SESSION) or $_SESSION['roleid'] >= 6) {
			header('location: ' . URL . 'problem/401/privileges', true, 301);
			return;
		}

		$userid = $_SESSION['userid'];

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$file = basename($_FILES['photo']['name']);
			$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
			$file = PHOTOS . "user_$userid.$ext";

			if ($_FILES['photo']['size'] <= 500000) {
				if (move_uploaded_file($_FILES['photo']['tmp_name'], $file)) {
					$path = "/storage/photos/user_$userid.$ext";
					$this->db->update('user', $userid, ['photo' => $path]);
				}
			}

			header('location: ' . URL . 'user/info', true, 301);
		}

		$query_user = $this->db->select('user', [':id' => $userid]);

		if (!$query_user) {
			header('location: ' . URL . 'problem/401/invalid_user_id', true, 401);
			return;
		}

		unset($query_user['id']);
		unset($query_user['password']);

		$query_role = $this->db->select('role', [':id' => $query_user['role_id']]);

		if (!$query_role) {
			header('location: ' . URL . 'problem/500', true, 500);
			return;
		}

		$query_user['role'] = $query_role['label'];
		unset($query_user['role_id']);

		if (!is_null($query_user['photo'])) {
			// display user photo
			$query_user['photo'] = "
			<div
				class='userinfo__photo'
				style=\"background-image: url('$query_user[photo]');\"
			>
			</div>";
		} else {
			// upload user photo
			$query_user['photo'] = "
			<form class='userinfo__form' method='post' enctype='multipart/form-data'>
				<input type='file' class='userinfo__form__input' name='photo' accept='image/*' />
				<button type='submit' class='userinfo__form__submit'>
					Upload
				</button>
			</form>";
		}

		$this->render(['info' => $query_user]);
	}

	/** Info about user's orders */
	public function orders()
	{
		if (!array_key_exists('roleid', $_SESSION) or $_SESSION['roleid'] >= 6) {
			header('location: ' . URL . 'problem/401/privileges', true, 301);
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
					$service = $this->db->select('service', [':id' => $serviceid], true);
					$order['service_id'] = $service['label'];
				}

				$employeeid = $order['user_id'];
				if ($employeeid !== NULL) {
					$employee = $this->db->select('user', [':id' => $employeeid], true);
					$order['user_id'] = $employee['name'];
				}

				// rename 'pet_id' to 'pet'
				$order['pet'] = $order['pet_id'];
				unset($order['pet_id']);

				// rename 'user_id' to 'employee'
				$order['employee'] = $order['user_id'];
				unset($order['user_id']);

				// rename 'service_id' to 'service'
				$order['service'] = $order['service_id'];
				unset($order['service_id']);

				$order['pet'] = $petname;
				$info = array_merge($info, [$order['id'] => $order]);
			}
		}

		$this->render(['info' => $info]);
	}

	/** Info about user's pets */
	public function pets()
	{
		if (!array_key_exists('roleid', $_SESSION) or $_SESSION['roleid'] >= 6) {
			header('location: ' . URL . 'problem/401/privileges', true, 301);
			return;
		}

		$userid = $_SESSION['userid'];
		$query = $this->db->select('pet', [':user_id' => $userid], false);
		// remove 'id' and 'user_id' fields
		foreach ($query as &$item) {
			unset($item['id']);
			unset($item['user_id']);
		}

		$this->render(['info' => $query]);
	}

	/** Info about user's shifts */
	public function shifts()
	{
		if (!array_key_exists('roleid', $_SESSION) or $_SESSION['roleid'] >= 5) {
			header('location: ' . URL . 'problem/401/privileges', true, 301);
			return;
		}

		$userid = $_SESSION['userid'];
		$query = $this->db->select('shift', [':user_id' => $userid], false);

		if ($query) {
			foreach ($query as &$entry)
				unset($entry['user_id']);
		}

		$this->render(['info' => $query]);
	}
}
