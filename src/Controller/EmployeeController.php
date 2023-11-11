<?php

namespace App\Controller;

use App\Repository\EmployeeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\BrowserKit\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EmployeeController extends AbstractController
{
    public function __construct(
        private EmployeeRepository $employeeRepository
    ) {}

    #[Route('/employees', name: 'employee_list')]
    public function listAllEmployees(): Response
    {
        $employees = $this->employeeRepository->findAll();
        $template = 'employees.html.twig';
        return $this->render($template, [
            'employees' => $employees
        ]);

    }

    #[Route('/employees/{id}', name: 'employee_detail', requirements: ['id' => '\d+'])]
    public function employeeDetail(int $id): Response
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            // todo redirect to error page
        }
        $template = 'employee_detail.html.twig';
        return $this->render($template, [
            'employee' => $employee
        ]);
    }

    #[Route('/', name: 'app_home')]
    public function listNewestEmployees(): Response
    {
        $amount = 3;
        $employees = $this->employeeRepository->findNewestEmployees($amount);
        $template = 'index.html.twig';
        return $this->render($template, [
            'employees' => $employees
        ]);
    }

    #[Route('/employees/{id}/accounts', name: 'employee_accounts', requirements: ['id' => '\d+'])]
    public function listEmployeeAccounts(int $id): Response
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            // todo redirect to error page
        }
        $template = 'accounts.html.twig';
        return $this->render($template, [
            'employee' => $employee
        ]);
    }
}
