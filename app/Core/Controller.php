<?php

namespace Tirea\Core;

class Controller
{
	public $db = null;

	public $model = null;

	protected $twig = null;

	protected $params = [
		'navbar' => [
			'home' => '/',
			'contact' => '/contact',
			'order' => '/order',
		]
	];

	public function __construct($twig, $db)
	{
		$this->twig = $twig;
		$this->db = $db;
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
