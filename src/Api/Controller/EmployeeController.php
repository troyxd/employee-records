<?php

namespace App\Api\Controller;

use App\Api\Model\EmployeeDetailOutput;
use App\Api\Model\EmployeeInput;
use App\Repository\RoleRepository;
use FOS\RestBundle\Controller\AbstractFOSRestController;
use FOS\RestBundle\Controller\Annotations as Rest;
use App\Api\Model\EmployeeBasicOutput;
use App\Repository\EmployeeRepository;
use App\Entity\Employee;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\HttpKernel\Exception\HttpException;

class EmployeeController extends AbstractFOSRestController
{
    public function __construct(
        private readonly EmployeeRepository $employeeRepository,
        private readonly RoleRepository $roleRepository,
    ) {}

    /**
     * @return array{
     *     'employees': EmployeeBasicOutput[],
     *     '_links': array<string, string>
     * }
     */
    #[Rest\Get('/employees', name: 'api_employees_list')]
    #[Rest\View]
    public function list(): array
    {
        $employees = array_map(
            fn (Employee $employee) => EmployeeBasicOutput::fromEntity($employee, [
                'PUT' => $this->generateUrl('api_employees_update', ['id' => $employee->getId()]),
                'DELETE' => $this->generateUrl('api_employees_delete', ['id' => $employee->getId()]),
            ]),
            $this->employeeRepository->findAll()
        );

        return [
            'employees' => $employees,
            '_links' => [
                'POST' => $this->generateUrl('api_employees_create'),
            ],
        ];
    }

    #[Rest\Get('/employees/{id}', name: 'api_employees_detail', requirements: ['id' => '\d+'])]
    #[Rest\View]
    public function detail(int $id): EmployeeDetailOutput
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            throw new HttpException(404, message: "Employee with id:" . $id . " not found.");
        }

        return EmployeeDetailOutput::fromEntity($employee, [
            'PUT' => $this->generateUrl('api_employees_update', ['id' => $employee->getId()]),
            'DELETE' => $this->generateUrl('api_employees_delete', ['id' => $employee->getId()]),
        ]);
    }

    #[Rest\Post('/employees', name: 'api_employees_create')]
    #[ParamConverter('employeeInput', converter: 'fos_rest.request_body')]
    #[Rest\View(statusCode: 201)]
    public function create(EmployeeInput $employeeInput, ConstraintViolationListInterface $errors): EmployeeDetailOutput
    {
        if ($errors->count() > 0) {
            throw new HttpException(400, message: implode("\n", array_map(
                fn (ConstraintViolationInterface $constraintViolation) => $constraintViolation->getMessage(),
                array(...$errors)
            )));
        }

        $employee = $employeeInput->toEntity();

        foreach ($employeeInput->roles as $roleId) {
            $roleEntity = $this->roleRepository->find($roleId);
            if ($roleEntity === null) {
                throw new HttpException(400, message: "Role with id:" . $roleId . " not found.");
            }
            $employee->addRole($roleEntity);
        }

        $this->employeeRepository->save($employee);

        return EmployeeDetailOutput::fromEntity($employee, [
            'PUT' => $this->generateUrl('api_employees_update', ['id' => $employee->getId()]),
            'DELETE' => $this->generateUrl('api_employees_delete', ['id' => $employee->getId()]),
        ]);
    }

    #[Rest\Put('employees/{id}', name: 'api_employees_update', requirements: ['id' => '\d+'])]
    #[ParamConverter('employeeInput', converter: 'fos_rest.request_body')]
    #[Rest\View(statusCode: 200)]
    public function update(int $id, EmployeeInput $employeeInput, ConstraintViolationListInterface $errors): EmployeeDetailOutput
    {
        $employee = $this->employeeRepository->find($id);

        if ($employee === null) {
            throw new HttpException(404, message: "Employee with id:" . $id . " doesn't exist.");
        }
        if ($errors->count() > 0) {
            throw new HttpException(400, message: implode("\n", array_map(
                fn (ConstraintViolationInterface $constraintViolation) => $constraintViolation->getMessage(),
                array(...$errors)
            )));
        }

        $employee = $employeeInput->toEntity($employee);

        foreach ($employeeInput->roles as $roleId) {
            $roleEntity = $this->roleRepository->find($roleId);
            if ($roleEntity === null) {
                throw new HttpException(400, message: "Role with id:" . $roleId . " not found.");
            }
            $employee->addRole($roleEntity);
        }

        $this->employeeRepository->save($employee);
        return EmployeeDetailOutput::fromEntity($employee, [
            'POST' => $this->generateUrl('api_employees_create'),
            'PUT' => $this->generateUrl('api_employees_update', ['id' => $employee->getId()]),
            'DELETE' => $this->generateUrl('api_employees_delete', ['id' => $employee->getId()]),
        ]);
    }

    #[Rest\Delete('employees/{id}', name: 'api_employees_delete', requirements: ['id' => '\d+'])]
    #[Rest\View(statusCode: 204)]
    public function delete(int $id): void
    {
        $employee = $this->employeeRepository->find($id);
        if ($employee === null) {
            throw new HttpException(404, message: "Employee with id:" . $id . " not found.");
        }
        $this->employeeRepository->remove($employee);
    }

}