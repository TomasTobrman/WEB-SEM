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
		return $this->pdo->query("SELECT $column FROM $table" . (isset($condition) ? "WHERE $condition" : "") . ";")->fetchAll();
	}
}
