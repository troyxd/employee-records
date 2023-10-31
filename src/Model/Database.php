<?php

namespace App\Model;

final class Database
{
    protected array $accounts = array();
    protected array $employees = array();
    public function __construct () {
        $this->accounts[0] = new Account('Account 1', 'Email', 'January 1, 2024');
        $this->accounts[1] = new Account('Account 2', 'Social media', 'January 5, 2024');
        $this->accounts[2] = new Account('Account 1', 'Email', 'Febuary 6, 2024');
        $this->accounts[3] = new Account('Account 2', 'Social media', 'January 12, 2024');
        $this->employees[0] = new Employee(1, 'John Doe', 'images/johndoe.jpg', 'John Doe', ['Designer', 'Developer'], 'johndoe@gmail.com', 123456789, 'www.johndoe.com', [$this->accounts[0], $this->accounts[1]], 'John Doe description.' );
        $this->employees[1] = new Employee(2, 'Jane Doe', 'images/janedoe.jpeg', 'Jane Doe', ['Manager'], 'janedoe@gmail.com', 987654321, 'www.janedoe.com', [$this->accounts[2], $this->accounts[3]], 'Jane Doe description.' );
        $this->accounts[0]->setEmployee($this->employees[0]);
        $this->accounts[1]->setEmployee($this->employees[0]);
        $this->accounts[2]->setEmployee($this->employees[1]);
        $this->accounts[3]->setEmployee($this->employees[1]);
    }
    public function getAccounts($id): array {
        return $this->getEmployee($id)->getAccounts();
    }
    public function getNewestEmployees(int $amount): array
    {
        $employees = [];
        for ($i = 0; $i < $amount; $i++) {
            $employees[] = $this->employees[$i];
        }
        return $employees;
    }

    public function getEmployees(): array {
        return $this->employees;
    }

    public function getEmployee(int $id): ?Employee
    {
        foreach ($this->employees as $employee) {
            if ($employee->getId() === $id) {
                return $employee;
            }
        }
        return null;
    }
}