<?php

namespace Tirea\Controller;

class User extends \Tirea\Core\Controller
{
	public function index()
	{
		$this->render('User/index.twig', []);
	}

	public function info()
	{
		$this->render('User/info.twig', []);
	}

	public function login()
	{
		$this->render('User/login.twig', []);
	}

	public function register()
	{
		$this->render('User/register.twig', []);
	}
}
