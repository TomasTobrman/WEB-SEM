<?php

namespace Tirea\Core;

class Controller
{
	public $db = null;

	public $model = null;

	protected $twig = null;

	protected $params = [
		'nav_links' => [
			'home' => '/',
			'contact' => '/contact',
		],
		'user' => [
			// 'status' => 'logged-in',
			'status' => '',
			'link' => '/user/login',
			'label' => 'login',
		],
	];

	public function __construct($twig)
	{
		$this->twig = $twig;
	}

	protected function render($view, $params = array())
	{
		echo $this->twig->render($view, array_merge($params, $this->params));
	}
}
