<?php

namespace App\Controller;

use App\Filter\EmployeeFilter;
use App\Form\DeleteType;
use App\Repository\EmployeeRepository;
use App\Repository\AccountRepository;
use App\Entity\Employee;
use App\Entity\Account;
use App\Form\EmployeeType;
use App\Form\AccountType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/employees')]
class EmployeeController extends AbstractController
{
    public function __construct(
        private readonly EmployeeRepository $employeeRepository,
        private readonly AccountRepository $accountRepository
    ) {}

    #[Route('/', name: 'newest_employees')]
    public function listNewestEmployees(Request $request): Response
    {
        $amount = 3;
        $employees = $this->employeeRepository->findNewestEmployees($amount);

        $template = 'index.html.twig';
        return $this->render($template, [
            'employees' => $employees,
        ]);
    }

    #[Route('/all', name: 'employee_list')]
    public function listAllEmployees(EmployeeFilter $employeeFilter): Response
    {
        $employees = $this->employeeRepository->findByFilter($employeeFilter);
        $template = 'employee/list.html.twig';
        return $this->render($template, [
            'employees' => $employees
        ]);

    }

    #[Route('/{id}', name: 'employee_detail', requirements: ['id' => '\d+'])]
    public function employeeDetail(int $id): Response
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            return $this->redirectToRoute('404_error');
        }
        $template = 'employee/detail.html.twig';
        return $this->render($template, [
            'employee' => $employee,
            'deleteUrl' => $this->generateUrl('api_employees_delete', ['id' => $id]),
            'link' => $this->generateUrl('employee_list')
        ]);
    }

    #[Route('/{id}/accounts', name: 'employee_accounts', requirements: ['id' => '\d+'])]
    public function listEmployeeAccounts(int $id): Response
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            return $this->redirectToRoute('404_error');
        }
        $template = 'account/list.html.twig';
        $deleteUrls = [];
        foreach ($employee->getAccounts() as $account) {
            $deleteUrls[$account->getId()] = $this->generateUrl('api_accounts_delete', ['id' => $account->getId()]);
        }
        return $this->render($template, [
            'employee' => $employee,
            'deleteUrls' => $deleteUrls,
            'link' => $this->generateUrl('employee_accounts', ['id' => $id])
        ]);
    }

    #[Route('/new', name: 'employee_new')]
    public function createNewEmployee(Request $request): Response
    {
        $employee = new Employee();
        $form = $this->createForm(EmployeeType::class, $employee);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $employee = $form->getData();
            $this->employeeRepository->save($employee);
            return $this->redirectToRoute('employee_list');
        }

        $template = 'employee/create.html.twig';
        return $this->render($template, [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/acccounts/new', name: 'account_new', requirements: ['id' => '\d+'])]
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
            $this->accountRepository->save($account);
            return $this->redirectToRoute('employee_accounts', [
                'id' => $id
            ]);
        }

        $template = 'account/create.html.twig';
        return $this->render($template, [
            'form' => $form,
            'employee' => $employee
        ]);
    }

    #[Route('/{id}/edit', name: 'employee_edit', requirements: ['id' => '\d+'])]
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
            $this->employeeRepository->save($employee);
            return $this->redirectToRoute('employee_detail', [
                'id' => $id
            ]);
        }

        $template = 'employee/edit.html.twig';
        return $this->render($template, [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'employee_delete', requirements: ['id' => '\d+'])]
    public function deleteEmployee(Request $request, int $id): Response
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            return $this->redirectToRoute('404_error');
        }

        $form = $this->createForm(DeleteType::class, [], [
            'entity' => 'employee'
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->employeeRepository->remove($employee);

            return $this->redirectToRoute('employee_list');
        }

        $template = 'employee/delete.html.twig';
        return $this->render($template, [
            'employee' => $employee,
            'form' => $form
        ]);
    }

}
