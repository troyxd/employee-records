<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ErrorController extends AbstractController
{
    #[Template('error.html.twig')]
    #[Route('/error', name: 'app_error')]
    public function index(): array
    {
        // TODO
        return [];
    }
}
