<?php

namespace Tirea\Controller;

class Home extends \Tirea\Core\Controller
{
	public function index()
	{
		$this->render('Home/index.twig', ['header' => true, 'message' => 'Welcome Home']);
	}
}
