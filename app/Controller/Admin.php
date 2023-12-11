<?php

namespace Tirea\Controller;

class Admin extends \Tirea\Core\Controller
{
	public function index()
	{
		if (!array_key_exists('roleid', $_SESSION) or $_SESSION['roleid'] >= 3) {
			header('location: ' . URL . 'problem/401/privileges');
			return;
		}

		$this->render();
	}

	public function edit($table)
	{
		if (!array_key_exists('roleid', $_SESSION) or $_SESSION['roleid'] >= 3) {
			header('location: ' . URL . 'problem/401/privileges');
			return;
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$query = $this->db->select($table, "*");
			$this->render(['table' => $table, 'info' => $query]);
			return;
		}

		$action = $_POST['action'];

		if ($action === 'update') {
			unset($_POST['action']);
			$column = $_POST['column'];
			$value = $_POST['value'];
			$data = [$column => $value];
			$this->db->update($table, $data, "id = $_POST[row_id]");
			$query = $this->db->select($table, $column, "id = $_POST[row_id]");
			echo $query[0][$column];
			return;
		}
		
		if ($action === 'insert') {
			unset($_POST['action']);
			$this->db->insert($table, $_POST);
			header('location: ' . URL . "admin/edit/$table");
			return;
		}
		
		if ($action === 'remove') {
			unset($_POST['action']);
			$this->db->remove($table, "id = $_POST[row_id]");
			return;
		}
	}

	public function add($table)
	{
		if (!array_key_exists('roleid', $_SESSION) or $_SESSION['roleid'] >= 3) {
			header('location: ' . URL . 'problem/401/privileges');
			return;
		}

		$query = $this->db->select($table, "*");
		$this->render(['table' => $table, 'info' => $query]);
	}
}
