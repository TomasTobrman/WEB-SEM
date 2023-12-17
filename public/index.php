<?php

// base directories
define('ROOT', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('APP', ROOT . 'app' . DIRECTORY_SEPARATOR);

// require composer autoload
if (file_exists(ROOT . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php')) {
	require ROOT . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
}


// FIX: uncomment
// if (getenv("APP_DEBUG") == 1) {
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$whoops = new \Whoops\Run;
$whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
$whoops->register();
// } 

// call Config _construct
$config = new \Tirea\Config\Config();

// call Application _construct
$app = new \Tirea\Core\Application();
