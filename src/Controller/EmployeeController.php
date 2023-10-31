<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EmployeeController extends AbstractController
{
    #[Template('employees.html.twig')]
    #[Route('/employees', name: 'employee_list')]
    public function list(EntityManagerInterface $entityManager): array
    {
        $employees = $entityManager->getRepository(Employee::class)->findAll();
        return [
            'employees' => $employees
        ];
    }

    #[Template('employee_detail.html.twig')]
    #[Route('/{id}', name: 'employee_detail', requirements: ['id' => '\d+'])]
    public function detail(EntityManagerInterface $entityManager, int $id): array
    {
        return [
            'employee' => $entityManager->getRepository(Employee::class)->find($id)
        ];
    }
}
