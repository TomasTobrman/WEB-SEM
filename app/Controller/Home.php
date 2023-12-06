<?php

namespace Tirea\Controller;

class Home extends \Tirea\Core\Controller
{
	public function index()
	{
		$this->render(['header' => true, 'message' => 'Welcome Home']);
	}
}
