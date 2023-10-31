<?php

namespace App\Model;

class Account
{
    private string $name;
    private string $type;
    private string $expirationDate;
    private ?\App\Model\Employee $employee;

    /**
     * @param string $name
     * @param string $type
     * @param string $expirationDate
     */
    public function __construct(string $name, string $type, string $expirationDate)
    {
        $this->name = $name;
        $this->type = $type;
        $this->expirationDate = $expirationDate;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getExpirationDate(): string
    {
        return $this->expirationDate;
    }

    public function getEmployee(): Employee
    {
        return $this->employee;
    }

    public function setEmployee(Employee $employee): void
    {
        $this->employee = $employee;
    }
}