<?php

namespace Tirea\Core;

class Application
{
	private $controller = null;

	private $action = null;

	private $params = array();

	private $twig_loader = null;

	private $twig = null;

	private $db = null;

	public function __construct()
	{
		session_start();

		if ($this->twig_loader == null)
			$this->twig_loader = new \Twig\Loader\FilesystemLoader(APP . 'View');

		if ($this->twig == null)
			$this->twig = new \Twig\Environment($this->twig_loader);

		if ($this->db == null)
			$this->db = new \Tirea\Model\DB();

		$this->split_url();

		if (!$this->controller) {
			$page = new \Tirea\Controller\Home($this->twig, $this->db);
			$page->index();
		} elseif (file_exists(APP . "Controller/$this->controller.php")) {
			$this->controller = "\\Tirea\\Controller\\$this->controller";
			$this->controller = new $this->controller($this->twig, $this->db);
			if (method_exists($this->controller, $this->action)) {
				if (!empty($this->params)) {
					call_user_func_array(array($this->controller, $this->action), $this->params);
				} else {
					$this->controller->{$this->action}();
				}
			} else {
				header("location: " . URL . "problem/404", true, 404);
			}
		} else {
			header("location: " . URL . "problem/404", true, 404);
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

		if (is_numeric($this->action[0]))
			$this->action = "_$this->action";

		unset($url[0], $url[1]);

		$this->params = array_values($url);
	}
}
