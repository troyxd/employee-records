<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EmployeeController extends AbstractController
{
    #[Template('employees.html.twig')]
    #[Route('/employees', name: 'employee_list')]
    public function list(): array
    {
        // TODO: get all employees
        return [];
    }

    #[Template('employee_detail.html.twig')]
    #[Route('/{id}', name: 'employee_detail', requirements: ['id' => '\d+'])]
    public function detail($id): array
    {
        // TODO: get employee by id
        return [];
    }

    // TODO: get employee accounts
}
