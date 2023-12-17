<?php

namespace Tirea\Controller;

// error pages
// TODO: rework
class Problem extends \Tirea\Core\Controller
{
	public function index()
	{
		$this->render();
	}

	// 404 error
	public function _404($reason = "page_not_found")
	{
		$msg = "";
		if (strcmp($reason, "page_not_found") === 0) {
			$msg = "page not found...";
		}

		$this->render(['msg' => $msg]);
	}

	// 401 error
	public function _401($reason = "invalid_user_id")
	{
		$msg = "";
		if (strcmp($reason, "invalid_user_id") === 0) {
			$msg = "invalid user id";
		} else if (strcmp($reason, "privileges") === 0) {
			$msg = "insufficient privileges";
		}

		$this->render(['msg' => $msg]);
	}

	// 500 error
	public function _500($reason = "server_error")
	{
		$msg = "";
		if (strcmp($reason, "server_error") === 0) {
			$msg = "internal server error";
		} elseif (strcmp($reason, "invalid_query") === 0) {
			$msg = "invalid sql query";
		}

		$this->render(['msg' => $msg]);
	}
}
