<?php

namespace Tirea\Model;

class DB
{
	private $pdo;

	public function __construct()
	{
		$this->pdo = new \PDO(DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
		$this->pdo->exec("set names " . DB_CHARSET);
		$this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
	}

	public function select($table, $column, $condition = null)
	{
		$stmt = $this->pdo->query("SELECT $column FROM `$table`" . (isset($condition) ? " WHERE $condition" : "") . ";");
		$stmt->setFetchMode(\PDO::FETCH_ASSOC);
		return $stmt->fetchAll();
	}

	public function insert($table, $data)
	{
		$columns = "";
		$values = "";

		foreach ($data as $column => $value) {
			$columns .= "$column, ";
			$values .= "'$value', ";
		}

		$columns = rtrim($columns, ', ');
		$values = rtrim($values, ', ');

		$this->pdo->exec("INSERT INTO $table ($columns) VALUES ($values);");
	}

	public function update($table, $data, $condition = 'id = 0')
	{
		$set = "";

		foreach ($data as $column => $value) {
			if ($value == null) {
				$set .= "$column = null, ";
				continue;
			}

			$set .= "$column = '$value', ";
		}

		$set = rtrim($set, ', ');

		$sql = "UPDATE $table SET $set WHERE $condition;";
		$this->pdo->exec($sql);
	}

	public function remove($table, $condition = 'id = 0')
	{
		$sql = "DELETE FROM $table WHERE $condition;";
		$this->pdo->exec($sql);
	}
}
