<?php

namespace App\Model;

class Employee
{
    private int $id;
    private string $name;
    private string $photo;
    private string $alt;
    private array $functions;
    private string $email;
    private int $phoneNumber;
    private string $webpage;
    private array $accounts;
    private string $description;

    /**
     * @param int $id
     * @param string $name
     * @param string $photo
     * @param string $alt
     * @param array $functions
     * @param string $email
     * @param string $phoneNumber
     * @param string $webpage
     * @param array $accounts
     * @param string $description
     */
    public function __construct(int $id, string $name, string $photo, string $alt, array $functions, string $email, string $phoneNumber, string $webpage, array $accounts, string $description)
    {
        $this->id = $id;
        $this->name = $name;
        $this->photo = $photo;
        $this->alt = $alt;
        $this->functions = $functions;
        $this->email = $email;
        $this->phoneNumber = $phoneNumber;
        $this->webpage = $webpage;
        $this->accounts = $accounts;
        $this->description = $description;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPhoto(): string
    {
        return $this->photo;
    }

    public function getAlt(): string
    {
        return $this->alt;
    }

    public function getFunctions(): array
    {
        return $this->functions;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }

    public function getWebpage(): string
    {
        return $this->webpage;
    }

    public function getAccounts(): array
    {
        return $this->accounts;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

}