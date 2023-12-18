<?php

namespace Tirea\Model;

/** Database connection and interface */
class DB
{
	/** @var \PDO|null $pdo Database connection interface */
	private \PDO|null $pdo;

	/** @var array $options Default PDO options */
	private $options = [\PDO::ATTR_CURSOR => \PDO::CURSOR_FWDONLY];

	/** @var array $defaults default row values (all nulls) */
	private $defaults = [
		'role' => [
			':id'          => null,
			':label'       => null,
			':description' => null,
		],
		'user' => [
			':id'      => null,
			':email'   => null,
			':name'    => null,
			':surname' => null,
			':phone'   => null,
			':photo'   => null,
			':role_id' => null,
		],
		'shift' => [
			':id'      => null,
			':start'   => null,
			':end'     => null,
			':user_id' => null,
		],
		'pet' => [
			':id'       => null,
			':name'     => null,
			':date_in'  => null,
			':date_out' => null,
			':user_id'  => null,
		],
		'service' => [
			':id'           => null,
			':label'        => null,
			':description'  => null,
			':price'        => null,
			':capacity'     => null,
			':availability' => null,
		],
		'client_order' => [
			':id'         => null,
			':time'       => null,
			':pet_id'     => null,
			':user_id'    => null,
			':service_id' => null,
		],
	];

	/** @var array $where SQL conditions with variable amount of providable data */
	private $where = [
		'role' => '(id = :id OR :id IS NULL)
					AND (label = :label OR :label IS NULL)
					AND (description = :description OR :description IS NULL)',
		'user' => '(id = :id OR :id IS NULL)
					AND (email = :email OR :email IS NULL)
					AND (name = :name OR :name IS NULL)
					AND (surname = :surname OR :surname IS NULL)
					AND (phone = :phone OR :phone IS NULL)
					AND (photo = :photo OR :photo IS NULL)
					AND (role_id = :role_id OR :role_id IS NULL)',
		'shift' => '(id = :id OR :id IS NULL)
					AND (start = :start OR :start IS NULL)
					AND (end = :end OR :end IS NULL)
					AND (user_id = :user_id OR :user_id IS NULL)',
		'pet' => '(id = :id OR :id IS NULL)
					AND (name = :name OR :name IS NULL)
					AND (date_in = :date_in OR :date_in IS NULL)
					AND (date_out = :date_out OR :date_out IS NULL)
					AND (user_id = :user_id OR :user_id IS NULL)',
		'service' => '(id = :id OR :id IS NULL)
					AND (label = :label OR :label IS NULL)
					AND (description = :description OR :description IS NULL)
					AND (price = :price OR :price IS NULL)
					AND (capacity = :capacity OR :capacity IS NULL)
					AND (availability = :availability OR :availability IS NULL)',
		'client_order' => '(id = :id OR :id IS NULL)
					AND (time = :time OR :time IS NULL)
					AND (pet_id = :pet_id OR :pet_id IS NULL)
					AND (user_id = :user_id OR :user_id IS NULL)
					AND (service_id = :service_id OR :service_id IS NULL)',
	];

	/** Create a database connection */
	public function __construct()
	{
		$this->pdo = new \PDO(DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
		$this->pdo->exec("set names " . DB_CHARSET);
		$this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
	}

	/**
	 * Select from a table on conditions
	 * @param string $table Database table identifier
	 * @param array $conditions SQL WHERE conditions to uphold while selecting and element
	 * @param bool $compress If there is only one result, return it as the top element
	 * @return array|false Selection result or false if something failed
	 */
	public function select($table, $conditions = array(), $compress = true): false|array
	{
		if (!array_key_exists($table, $this->defaults)) return false;

		$where = $this->where[$table];
		$query = "SELECT * FROM $table WHERE $where";

		$stmt = $this->pdo->prepare($query, $this->options);
		if (!$stmt->execute(array_merge($this->defaults[$table], $conditions))) return null;

		$res = $stmt->fetchAll(\PDO::FETCH_ASSOC);
		if (is_null($res) || empty($res)) return false;
		if ($compress && count($res) === 1) $res = $res[0];
		return $res;
	}

	/**
	 * Insert values into a table
	 * @param string $table Database table identifier
	 * @param array $values Values to insert into the table
	 * @return bool Insert status
	 */
	public function insert($table, $values = array()): bool
	{
		if (!array_key_exists($table, $this->defaults)) return false;

		$query = "INSERT INTO `$table` (";
		foreach (array_keys($values) as $key) $query .= "$key, ";
		$query = rtrim($query, ', ');
		$query .= ") VALUES (";
		foreach (array_keys($values) as $key) {
			$query .= ":$key, ";
			$values[":$key"] = $values[$key];
			unset($values[$key]);
		}
		$query = rtrim($query, ', ');
		$query .= ")";

		$stmt = $this->pdo->prepare($query, $this->options);
		return $stmt->execute($values);
	}

	/**
	 * Update values for a row with id in a table
	 * @param string $table Databse table identifier
	 * @param int|string $id ID of the row to update
	 * @param array $values Values to update on the row
	 * @return bool Update status
	 */
	public function update($table, $id, $values = array()): bool
	{
		if (!array_key_exists($table, $this->defaults)) return false;

		$query = "UPDATE $table SET ";

		foreach (array_keys($values) as $key) {
			$query .= "$key=:$key, ";
		}

		$query = rtrim($query, ', ');
		$query .= ' WHERE id = :id';

		$stmt = $this->pdo->prepare($query, $this->options);
		$stmt->bindValue(':id', intval($id), \PDO::PARAM_INT);
		foreach ($values as $key => $val) $stmt->bindValue(":$key", $val);
		return $stmt->execute();
	}

	/**
	 * Delete a row from a table on conditions
	 * @param string $table Database table identifier
	 * @param array $conditions SQL WHERE conditions to uphold while deleting rows
	 * @return bool Delete status
	 */
	public function delete($table, $conditions = array()): bool
	{
		if (!array_key_exists($table, $this->defaults)) return false;

		$where = $this->where[$table];
		$query = "DELETE FROM $table WHERE $where";

		$stmt = $this->pdo->prepare($query, $this->options);
		return $stmt->execute(array_merge($this->defaults[$table], $conditions));
	}
}
