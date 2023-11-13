<?php

namespace App\Entity;

use App\Repository\AccountRepository;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AccountRepository::class)]
class Account
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank(message: 'The username cannot be blank.')]
    #[Assert\Length(min: 3, max: 50)]
    #[Assert\NoSuspiciousCharacters]
    #[ORM\Column(length: 50, nullable: false)]
    private ?string $username = null;

    #[Assert\NotBlank(message: 'The password cannot be blank.')]
    #[Assert\Length(min: 8, max: 100)]
    #[Assert\PasswordStrength(
        minScore: 2,
    )]
    #[ORM\Column(length: 100, nullable: false)]
    private ?string $password = null;

    #[Assert\NotBlank(message: 'The expiration date cannot be blank.')]
    #[Assert\Type(
        type: 'DateTimeInterface',
        message: 'Date must be in the format YYYY-MM-DD.',
    )]
    #[Assert\GreaterThan(
        value: 'today',
        message: 'The expiration date must be in the future.',
    )]
    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: false)]
    private ?DateTimeInterface $expirationDate = null;

    #[ORM\ManyToOne(inversedBy: 'accounts')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Employee $employee = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getExpirationDate(): ?DateTimeInterface
    {
        return $this->expirationDate;
    }

    public function getFormatedExpirationDate(): string {
        return $this->expirationDate->format('d.m.Y');
    }

    public function setExpirationDate(DateTimeInterface $expirationDate): static
    {
        $this->expirationDate = $expirationDate;

        return $this;
    }

    public function getEmployee(): ?Employee
    {
        return $this->employee;
    }

    public function setEmployee(?Employee $employee): static
    {
        $this->employee = $employee;

        return $this;
    }
}
