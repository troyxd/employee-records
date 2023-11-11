<?php

namespace App\Controller;

use App\Repository\EmployeeRepository;
use App\Entity\Employee;
use App\Form\EmployeeType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;

class EmployeeController extends AbstractController
{
    public function __construct(
        private EmployeeRepository $employeeRepository,
        private EntityManagerInterface $entityManager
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
            return $this->redirectToRoute('404_error');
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
            return $this->redirectToRoute('404_error');
        }
        $template = 'accounts.html.twig';
        return $this->render($template, [
            'employee' => $employee
        ]);
    }

    #[Route('/employees/new', name: 'employee_new')]
    public function new(Request $request): Response
    {
        $employee = new Employee();
        $form = $this->createForm(EmployeeType::class, $employee);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $employee = $form->getData();
            $this->entityManager->persist($employee);
            $this->entityManager->flush();
            return $this->redirectToRoute('employee_list');
        }

        return $this->render('new_employee.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
