<?php

use App\{Model\Database, Router};
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

require_once __DIR__.'/../vendor/autoload.php';

$loader = new FilesystemLoader(__DIR__.'/../templates');
$twig = new Environment($loader);

$database = new Database();
$router = new Router($twig, $database);

$page = $_GET['page'] ?? 'index';
$id = $_GET['id'] ?? null;

echo $router->process($page, $id);