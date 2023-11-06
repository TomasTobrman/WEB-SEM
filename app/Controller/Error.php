<?php

namespace Tirea\Controller;

class Error extends \Tirea\Core\Controller
{
	public function index()
	{
		$this->render('Error/index.twig', ['message' => 'Error']);
	}
}
