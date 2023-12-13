<?php

namespace App\Api\Controller;

use App\Api\Model\AccountIntput;
use FOS\RestBundle\Controller\AbstractFOSRestController;
use FOS\RestBundle\Controller\Annotations as Rest;
use App\Repository\AccountRepository;
use App\Repository\EmployeeRepository;
use App\Entity\Account;
use App\Api\Model\AccountOutput;
use App\Api\Model\AccountInput;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AccountController extends AbstractFOSRestController
{
    public function __construct(
        private readonly AccountRepository $accountRepository,
        private readonly EmployeeRepository $employeeRepository,
    ) {}

    /**
     * @return array{
     *     'accounts': AccountOutput[],
     *     '_links': array<string, string>
     * }
     */
    #[Rest\Get('/employees/{id}/accounts', name: 'api_accounts_list')]
    #[Rest\View]
    public function listEmployeeAccounts(int $id): array
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            throw new HttpException(404, message: "Employee with id:" . $id . " not found.");
        }

        $accounts = array_map(
            fn (Account $account) => AccountOutput::fromEntity($account, [
                'PUT' => $this->generateUrl('api_accounts_update', ['id' => $account->getId()]),
                'DELETE' => $this->generateUrl('api_accounts_delete', ['id' => $account->getId()]),
            ]),
            $employee->getAccounts()->toArray()
        );

        return [
            'accounts' => $accounts,
            '_links' => [
                'POST' => $this->generateUrl('api_accounts_create', ['id' => $id]),
            ],
        ];
    }

    #[Rest\Post('/employees/{id}/accounts', name: 'api_accounts_create')]
    #[ParamConverter('accountInput', converter: 'fos_rest.request_body')]
    #[Rest\View(statusCode: 201)]
    public function createEmployeeAccount(int $id, AccountIntput $accountInput, ConstraintViolationListInterface $errors): AccountOutput
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            throw new HttpException(404, message: "Employee with id:" . $id . " not found.");
        }

        if ($errors->count() > 0) {
            throw new HttpException(400, message: implode("\n", array_map(
                fn (ConstraintViolationInterface $constraintViolation) => $constraintViolation->getMessage(),
                array(...$errors)
            )));
        }

        $account = $accountInput->toEntity();
        $employee->addAccount($account);
        $this->accountRepository->save($account);

        return AccountOutput::fromEntity($account, [
            'PUT' => $this->generateUrl('api_accounts_update', ['id' => $account->getId()]),
            'DELETE' => $this->generateUrl('api_accounts_delete', ['id' => $account->getId()]),
        ]);
    }


    #[Rest\Put('/accounts/{id}', name: 'api_accounts_update', requirements: ['id' => '\d+'])]
    #[ParamConverter('accountInput', converter: 'fos_rest.request_body')]
    #[Rest\View(statusCode: 201)]
    public function update(int $id, AccountIntput $accountInput, ConstraintViolationListInterface $errors): AccountOutput
    {
        $account = $this->accountRepository->find($id);

        if ($account === null) {
            throw new HttpException(404, message: "Account with id:" . $id . " not found.");
        }

        if ($errors->count() > 0) {
            throw new HttpException(400, message: implode("\n", array_map(
                fn (ConstraintViolationInterface $constraintViolation) => $constraintViolation->getMessage(),
                array(...$errors)
            )));
        }

        $account = $accountInput->toEntity($account);
        $this->accountRepository->save($account);

        return AccountOutput::fromEntity($account, [
            'PUT' => $this->generateUrl('api_accounts_update', ['id' => $account->getId()]),
            'DELETE' => $this->generateUrl('api_accounts_delete', ['id' => $account->getId()]),
        ]);
    }

    #[Rest\Delete('/accounts/{id}', name: 'api_accounts_delete', requirements: ['id' => '\d+'])]
    #[Rest\View(statusCode: 204)]
    public function delete(int $id): void
    {
        $account = $this->accountRepository->find($id);

        if ($account === null) {
            throw new HttpException(404, message: "Account with id:" . $id . " not found.");
        }

        $this->accountRepository->remove($account);
    }
}