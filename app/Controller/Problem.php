<?php

namespace Tirea\Controller;

class Problem extends \Tirea\Core\Controller
{
	public function index()
	{
		$this->render(['header' => true, 'message' => 'Error']);
	}

	public function _404()
	{
		$this->render(['header' => true, 'message' => '404']);
	}
}
