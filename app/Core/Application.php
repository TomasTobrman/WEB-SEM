<?php

namespace Tirea\Core;

class Application
{
	private $controller = null;

	private $action = null;

	private $params = array();

	public function __construct()
	{
		$this->split_url();

		if (!$this->controller) {
			$page = new \Tirea\Controller\Home();
			$page->index();
		} else {
			// for debugging. uncomment this if you have problems with the URL
			echo 'Controller: ' . $this->controller . '<br>';
			echo 'Action: ' . $this->action . '<br>';
			echo 'Parameters: ' . print_r($this->params, true) . '<br>';
			echo 'GET: ' . print_r($_GET, true) . '<br>';
		}
	}

	private function split_url()
	{
		if (!isset($_GET["url"])) return;

		$url = trim($_GET['url'], '/');
		$url = filter_var($url, FILTER_SANITIZE_URL);
		$url = explode('/', $url);

		$this->controller = isset($url[0]) ? $url[0] : null;
		$this->action = isset($url[1]) ? $url[1] : null;

		unset($url[0], $url[1]);

		$this->params = array_values($url);
	}
}
