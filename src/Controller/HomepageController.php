<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomepageController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function actionHomepage(Request $request): Response
    {
        return $this->forward(
            implode('::', [EmployeeController::class, 'listNewestEmployees']),
            query: $request->query->all()
        );
    }
}
