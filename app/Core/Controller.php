<?php

namespace Tirea\Core;

class Controller
{
	protected \Tirea\Model\DB|null $db = null;

	protected \Twig\Environment|null $twig = null;

	protected $params = array();

	public function __construct(\Twig\Environment $twig, \Tirea\Model\DB $db)
	{
		$this->twig = $twig;
		$this->db = $db;

		// set default roleid to invalid value
		if (!array_key_exists('roleid', $_SESSION))
			$_SESSION['roleid'] = 6;

		// set default userid to invalid value
		if (!array_key_exists('userid', $_SESSION))
			$_SESSION['userid'] = 0;

		// default twig params
		$this->params = [
			'roleid' => $_SESSION['roleid'],
			'userid' => $_SESSION['userid'],
		];

		// navbar links
		$links = [
			'navbar' => [
				'home' => '/',
				// links special for role_id = 1
				1 => [],
				// links special for role_id = 2
				2 => [],
				// links special for role_id = 3
				3 => ['admin' => '/admin'],
				// links special for role_id = 4
				4 => [],
				// links special for role_id = 5
				5 => [
					'my info' => '/user',
				],
				// login links
				':login' => [
					'login' => '/auth/login',
					'logout' => '/auth/logout'
				],
				// highlighted link
				':action' => ['order' => '/order'],
			]
		];

		// merge params and links
		$this->params = array_merge($this->params, $links);
	}

	protected function render($params = array())
	{
		$trace = debug_backtrace();

		// get calling class name
		$class = explode('\\', $trace[1]['class']);
		$controller = end($class);

		// get calling function name
		$action = $trace[1]['function'];

		// find a coresponding view
		$view = "$controller/$action.twig";

		// render view with default and provided params
		echo $this->twig->render($view, array_merge($this->params, $params));
	}
}
