<?php

namespace App\Controller;

use App\Repository\EmployeeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EmployeeController extends AbstractController
{
    public function __construct(
        private EmployeeRepository $employeeRepository
    ) {}

    #[Route('/employees', name: 'employee_list')]
    public function list(): Response
    {
        $employees = $this->employeeRepository->findAll();
        $template = 'employees.html.twig';
        return $this->render($template, [
            'employees' => $employees
        ]);

    }

    #[Route('/{id}', name: 'employee_detail', requirements: ['id' => '\d+'])]
    public function detail(int $id): Response
    {
        $employee = $this->employeeRepository->find($id);
        $template = 'employee.html.twig';
        return $this->render($template, [
            'employee' => $employee
        ]);
    }

    #[Route('/{id}/accounts', name: 'employee_accounts', requirements: ['id' => '\d+'])]
    public function listAccounts(int $id): Response
    {
        $employee = $this->employeeRepository->find($id);
        $template = 'accounts.html.twig';
        return $this->render($template, [
            'employee' => $employee
        ]);
    }
}
