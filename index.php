<?php
require_once 'core/Config.php';
require_once 'common/Utility.php';
require_once 'core/Controller.php';
require_once 'core/Database.php';

$config = include 'config.php';
foreach ($config as $k => $v) Config::set($k, $v);

$db = new Database();
Config::set('db', $db);

// === 4. Router ===
$controller = $_GET['controller'] ?? 'home';
$action     = $_GET['action'] ?? 'index';

$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = Config::get('base_path') . "app/controllers/{$controllerName}.php";

if (!file_exists($controllerFile)) {
    die("Controller not found: $controllerFile");
}

// === 5. NOW load the specific controller ===
require_once $controllerFile;

$request = array_merge($_GET, $_POST);
$request['controller'] = $controller;
$request['action']     = $action;

$controllerObj = new $controllerName($request);
$actionMethod  = $action . 'Action';

if (!method_exists($controllerObj, $actionMethod)) {
    die("Action not found: $actionMethod");
}

$controllerObj->$actionMethod();