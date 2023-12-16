<?php

namespace Tirea\Core;

class Controller
{
	protected $db = null;

	protected $twig = null;

	protected $params = array();

	public function __construct($twig, $db)
	{
		$this->twig = $twig;
		$this->db = $db;

		if (!array_key_exists('roleid', $_SESSION)) {
			$_SESSION['roleid'] = 6;
		}

		if (!array_key_exists('userid', $_SESSION)) {
			$_SESSION['userid'] = 0;
		}

		$this->params = [
			'roleid' => $_SESSION['roleid'],
			'userid' => $_SESSION['userid'],
		];

		$links = [
			'navbar' => [
				'home' => '/',
				1 => [],
				2 => [],
				3 => ['admin' => '/admin'],
				4 => [],
				5 => [
					'my info' => '/user',
				],
				':login' => [
					'login' => '/auth/login',
					'logout' => '/auth/logout'
				],
				':action' => ['order' => '/order'],
			]
		];

		$this->params = array_merge($this->params, $links);
	}

	protected function render($params = array())
	{
		$trace = debug_backtrace();
		$class = explode('\\', $trace[1]['class']);
		$controller = end($class);
		$action = $trace[1]['function'];

		$view = "$controller/$action.twig";
		echo $this->twig->render($view, array_merge($params, $this->params));
	}
}
