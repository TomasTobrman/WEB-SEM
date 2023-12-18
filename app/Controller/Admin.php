<?php

namespace Tirea\Controller;

/**
 * Administration Controller
 * @extends \Tirea\Model\DB
 */
class Admin extends \Tirea\Core\Controller
{
	/** Panel with links to edit pages */
	public function index()
	{
		if (!array_key_exists('roleid', $_SESSION) or $_SESSION['roleid'] >= 3) {
			header('location: ' . URL . 'problem/401/privileges', true, 301);
			return;
		}

		$this->render();
	}

	/**
	 * Edit a specified table
	 * @param string $table database table to display and edit
	 */
	public function edit($table)
	{
		if (!array_key_exists('roleid', $_SESSION) or $_SESSION['roleid'] >= 3) {
			header('location: ' . URL . 'problem/401/privileges', true, 301);
			return;
		}

		$roleid = $_SESSION['roleid'];

		// check privileges
		switch ($table) {
			case 'role':
				if ($roleid > 1) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			case 'user':
				if ($roleid > 2) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			case 'shift':
				if ($roleid !== 3 && $roleid !== 1) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			case 'pet':
				if ($roleid > 3) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			case 'service':
				if ($roleid > 3) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			case 'client_order':
				if ($roleid > 2) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			default:
				header('location: ' . URL . 'problem/404', true, 404);
				return;
		}

		// display page with an info table
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$info = $this->db->select($table);
			if (!$info) {
				header('location: ' . URL . 'problem/500', true, 500);
				return;
			}
			$this->render(['table' => $table, 'info' => $info]);
			return;
		}

		$action = $_POST['action'];

		// update value in a table
		if ($action === 'update') {
			unset($_POST['action']);
			$column = $_POST['column'];
			$value = $_POST['value'];
			$id = $_POST['row_id'];
			$data = [$column => $value];

			if (!$this->db->update($table, $id, $data)) {
				header('location: ' . URL . 'problem/500', true, 500);
				return;
			}

			$query = $this->db->select($table, [':id' => $id]);
			if (!$query) {
				header('location: ' . URL . 'problem/500', true, 500);
				return;
			}

			echo $query[$column];
			return;
		}

		// insert a row into a table
		if ($action === 'insert') {
			unset($_POST['action']);

			$this->db->insert($table, $_POST);

			header('location: ' . URL . "admin/edit/$table", true, 301);
			return;
		}

		// remove a row from a table
		if ($action === 'remove') {
			unset($_POST['action']);
			$this->db->delete($table, [':id' => $_POST['row_id']]);
			return;
		}
	}

	/**
	 * Add a row into a table
	 * @param string $table database to add a row to
	 */
	public function add($table)
	{
		if (!array_key_exists('roleid', $_SESSION) or $_SESSION['roleid'] >= 3) {
			header('location: ' . URL . 'problem/401/privileges', true, 401);
			return;
		}

		$roleid = $_SESSION['roleid'];

		// check privileges
		switch ($table) {
			case 'role':
				if ($roleid > 1) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			case 'user':
				if ($roleid > 2) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			case 'shift':
				if ($roleid !== 3 && $roleid !== 1) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			case 'pet':
				if ($roleid > 3) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			case 'service':
				if ($roleid > 3) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			case 'client_order':
				if ($roleid > 2) {
					header('location: ' . URL . 'problem/401/privileges', true, 401);
					return;
				}
				break;
			default:
				header('location: ' . URL . 'problem/404', true, 404);
				return;
		}

		// FIX: rework
		$query = $this->db->select($table);

		if (!$query) {
			header('location: ' . URL . 'problem/500', true, 500);
			return;
		}

		$this->render(['table' => $table, 'info' => $query]);
	}
}
