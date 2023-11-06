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
		} elseif (file_exists(APP . "Controller/$this->controller.php")) {
			$this->controller = "\\Tirea\\Controller\\$this->controller";
			$this->controller = new $this->controller();
			if (method_exists($this->controller, $this->action)) {
				if (!empty($this->params)) {
					// Call the method and pass arguments to it
					call_user_func_array(array($this->controller, $this->action), $this->params);
				} else {
					// If no parameters are given, just call the method without parameters, like $this->home->method();
					$this->controller->{$this->action}();
				}
			} else {
				header("location: " . URL . "error");
			}
		} else {
			header("location: " . URL . "error");
		}
	}

	private function split_url()
	{
		if (!isset($_GET["url"])) return;

		$url = trim($_GET['url'], '/');
		$url = filter_var($url, FILTER_SANITIZE_URL);
		$url = explode('/', $url);

		$this->controller = isset($url[0]) ? $url[0] : null;
		$this->action = isset($url[1]) ? $url[1] : "index";

		unset($url[0], $url[1]);

		$this->params = array_values($url);
	}
}
