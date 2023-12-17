<?php

namespace Tirea\Config;

class Config
{
	public function __construct()
	{
		$this->define_url();
		$this->define_db();
		$this->define_storage();
	}

	// url specific defines
	private function define_url()
	{
		define('URL_PUBLIC_FOLDER', 'public');
		define('URL_PROTOCOL', '//');
		define('URL_DOMAIN', $_SERVER['HTTP_HOST']);
		define('URL_SUB_FOLDER', str_replace(URL_PUBLIC_FOLDER, '', dirname($_SERVER['SCRIPT_NAME'])));
		define('URL', URL_PROTOCOL . URL_DOMAIN . URL_SUB_FOLDER);
	}

	// database specific defines
	private function define_db()
	{
		define('DB_TYPE', 'mysql');
		define('DB_HOST', 'localhost');
		define('DB_NAME', 'websem');
		define('DB_USER', 'websem_user');
		define('DB_PASS', 'websemaccess');
		define('DB_CHARSET', 'utf8');
	}

	// storage specific defines
	private function define_storage()
	{
		define('STORAGE', ROOT . 'public' . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR);
		define('PHOTOS', STORAGE . 'photos' . DIRECTORY_SEPARATOR);
	}
}
