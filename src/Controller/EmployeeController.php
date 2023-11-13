<?php

namespace App\Controller;

use App\Repository\EmployeeRepository;
use App\Entity\Employee;
use App\Entity\Account;
use App\Form\EmployeeType;
use App\Form\AccountType;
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
    public function createNewEmployee(Request $request): Response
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
            'form' => $form,
        ]);
    }

    #[Route('/employees/{id}/acccounts/new', name: 'account_new', requirements: ['id' => '\d+'])]
    public function createNewEmployeeAccount(Request $request, int $id): Response
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            return $this->redirectToRoute('404_error');
        }

        $account = (new Account())->setEmployee($employee);
        $form = $this->createForm(AccountType::class, $account);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $account = $form->getData();
            $this->entityManager->persist($account);
            $this->entityManager->flush();
            return $this->redirectToRoute('employee_accounts', [
                'id' => $id
            ]);
        }

        return $this->render('new_account.html.twig', [
            'form' => $form,
            'employee' => $employee
        ]);
    }

    #[Route('/employees/{id}/edit', name: 'employee_edit', requirements: ['id' => '\d+'])]
    public function editEmployeeDetails(Request $request, int $id): Response
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            return $this->redirectToRoute('404_error');
        }

        $form = $this->createForm(EmployeeType::class, $employee);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $employee = $form->getData();
            $this->entityManager->persist($employee);
            $this->entityManager->flush();
            return $this->redirectToRoute('employee_detail', [
                'id' => $id
            ]);
        }

        return $this->render('edit_employee.html.twig', [
            'form' => $form,
            'employee' => $employee
        ]);
    }

}
