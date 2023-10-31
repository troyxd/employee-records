<?php

namespace App\Controller;

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Account;

class AccountsController extends AbstractController
{
    #[Template('accounts.html.twig')]
    #[Route('/accounts/{id}', name: 'employee_accounts')]
    public function list(EntityManagerInterface $entityManager, int $employeeId): array
    {
        // find all accounts where employee_id = $id
        $accounts = $entityManager->getRepository(Account::class)->findBy(['employee_id' => $employeeId]);
        return [
            'accounts' => $accounts
        ];
    }
}
