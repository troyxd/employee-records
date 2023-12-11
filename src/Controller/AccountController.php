<?php

namespace App\Controller;

use App\Form\DeleteType;
use App\Repository\AccountRepository;
use App\Form\AccountType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;

class AccountController extends AbstractController
{
    public function __construct(
        private readonly AccountRepository $accountRepository,
    ) {}

    #[Route('/accounts/{id}/edit', name: 'account_edit', requirements: ['id' => '\d+'])]
    public function editAccount(Request $request, int $id): Response
    {
        $account = $this->accountRepository->find($id);
        if ($account === null) {
            return $this->redirectToRoute('404_error');
        }

        $form = $this->createForm(AccountType::class, $account);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $account = $form->getData();
            $this->accountRepository->save($account);
            return $this->redirectToRoute('employee_accounts', [
                'id' => $account->getEmployee()->getId()
            ]);
        }

        $template = 'account/edit.html.twig';
        return $this->render($template, [
            'form' => $form,
        ]);
    }

    #[Route('/accounts/{id}/delete', name: 'account_delete', requirements: ['id' => '\d+'])]
    public function deleteAccount(Request $request, int $id): Response
    {
        $account = $this->accountRepository->find($id);
        if ($account === null) {
            return $this->redirectToRoute('404_error');
        }

        // TODO create delete account form
        $form = $this->createForm(DeleteType::class, [], [
            'entity' => 'account'
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $employeeId = $account->getEmployee()->getId();
            $this->accountRepository->remove($account);

            $this->addFlash('success', "Account was successfully deleted.");
            return $this->redirectToRoute('employee_accounts', ['id' => $employeeId]);
        }

        $template = 'account/delete.html.twig';
        return $this->render($template, [
            'account' => $account,
            'form' => $form
        ]);

    }

}
