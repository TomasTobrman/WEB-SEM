<?php

namespace Tirea\Core;

/** Application entry point */
class Application
{
	/** @var string|object $controller Controller to call on its url */
	private $controller = null;

	/** @var string $action Method of the controller to call on its url */
	private $action = null;

	/** @var array $params Method parameters specified by the url */
	private $params = array();

	/** @var \Twig\Loader\FilesystemLoader|null $twig_loader Twig filesystem loader */
	private \Twig\Loader\FilesystemLoader|null $twig_loader = null;

	/** @var \Twig\Environment|null $twig Twig environment instance for page rendering */
	private \Twig\Environment|null $twig = null;

	/** @var \Tirea\Model\DB|null $db Database model instance */
	private \Tirea\Model\DB|null $db = null;

	/** Start application and call the right controller action */
	public function __construct()
	{
		session_start();

		// make a new twig loader instance
		if ($this->twig_loader == null)
			$this->twig_loader = new \Twig\Loader\FilesystemLoader(APP . 'View');

		// make a new twig instance
		if ($this->twig == null)
			$this->twig = new \Twig\Environment($this->twig_loader);

		// make a new database connection
		if ($this->db == null)
			$this->db = new \Tirea\Model\DB();

		// get info from url
		$this->split_url();

		if (!$this->controller) {
			// render home page
			$page = new \Tirea\Controller\Home($this->twig, $this->db);
			$page->index();
		} elseif (file_exists(APP . "Controller/$this->controller.php")) {
			$this->controller = "\\Tirea\\Controller\\$this->controller";
			$this->controller = new $this->controller($this->twig, $this->db);

			// call controller action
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

	/** Get info from the url */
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
