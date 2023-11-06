<?php

namespace Tirea\Config;

class Config
{
	public function __construct()
	{
		$this->define_url();
		$this->define_db();
	}

	private function define_url()
	{
		define('URL_PUBLIC_FOLDER', 'public');
		define('URL_PROTOCOL', '//');
		define('URL_DOMAIN', $_SERVER['HTTP_HOST']);
		define('URL_SUB_FOLDER', str_replace(URL_PUBLIC_FOLDER, '', dirname($_SERVER['SCRIPT_NAME'])));
		define('URL', URL_PROTOCOL . URL_DOMAIN . URL_SUB_FOLDER);
	}

	private function define_db()
	{
		define('DB_TYPE', 'mysql');
		define('DB_HOST', '127.0.0.1');
		define("DB_NAME", "websem");
		define("DB_USER", "root");
		define("DB_PASS", "root");
		define('DB_CHARSET', 'utf8');
	}
}
