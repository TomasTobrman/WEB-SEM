<?php

namespace Tirea\Core;

class Controller
{
	public $db = null;

	public $model = null;

	protected $twig_loader = null;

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

	public function __construct()
	{
		$this->twig_loader = new \Twig\Loader\FilesystemLoader(APP . 'View');
		$this->twig = new \Twig\Environment($this->twig_loader);
	}

	protected function render($view, $params = array())
	{
		echo $this->twig->render($view, array_merge($params, $this->params));
	}
}
