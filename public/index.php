<?php
require_once __DIR__.'/../vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader(__DIR__.'/../templates');
$twig = new \Twig\Environment($loader);

$page = $_GET['page'] ?? 'index';

switch ($page) {
    case 'index':
    case 'accounts':
    case 'employees':
    case 'employee_detail':
    break;
    default:
        $page = 'error';
        break;
}

$template = $twig->load("$page.html");
echo $template->render();