<?php

namespace App\Entity;

use App\Repository\EmployeeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
class Employee
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank(message: 'Name cannot be blank.')]
    #[Assert\Length(
        min: 3,
        max: 100,
        minMessage: 'Name must be at least {{ limit }} characters long.',
        maxMessage: 'Name cannot be longer than {{ limit }} characters long.'
    )]
    #[ORM\Column(length: 100, nullable: false)]
    private ?string $name = null;

    #[Assert\NotBlank(message: 'Photo url cannot be blank.')]
    #[Assert\Url(
        message: '{{ value }} must be a valid URL.',
        protocols: ['http', 'https', 'ftp']
    )]
    #[ORM\Column(length: 255, nullable: false)]
    private ?string $photo = null;

    #[Assert\NotBlank(message: 'Email cannot be blank.')]
    #[Assert\Email(
        message: '"{{ value }}" is not a valid email.',
        mode: 'html5-allow-no-tld'
    )]
    #[ORM\Column(length: 100, nullable: false)]
    private ?string $email = null;

    #[Assert\NotBlank(message: 'Phone number cannot be blank.')]
    #[Assert\Length(
        min: 9,
        max: 13,
        minMessage: 'Phone number must be at least {{ limit }} characters long.',
        maxMessage: 'Phone number cannot be longer than {{ limit }} characters long.'
    )]
    #[Assert\Regex(
        pattern: '/^(\+420)?[\s]?[0-9]{3}[\s]?[0-9]{3}[\s]?[0-9]{3}$/',
        message: '{{ value }} is not a valid CZ phone number. Valid format is +420 123 456 789 or 123 456 789.'
    )]
    #[ORM\Column(length: 20, nullable: false)]
    private ?string $phoneNumber = null;

    #[Assert\NotBlank(message: 'Webpage cannot be blank.')]
    #[Assert\Length(
        max: 100,
        maxMessage: 'Webpage cannot be longer than {{ limit }} characters long.'
    )]
    #[ORM\Column(length: 100, nullable: false)]
    private ?string $webpage = null;

    #[Assert\NotBlank(message: 'Description cannot be blank.')]
    #[Assert\Length(
        min: 10,
        max: 1000,
        minMessage: 'Description must be at least {{ limit }} characters long.',
        maxMessage: 'Description cannot be longer than {{ limit }} characters long.',
    )]
    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\OneToMany(mappedBy: 'employee', targetEntity: Account::class, orphanRemoval: true)]
    private Collection $accounts;

    #[ORM\ManyToMany(targetEntity: Role::class, inversedBy: 'employees', cascade: ['remove'])]
    private Collection $roles;

    public function __construct()
    {
        $this->accounts = new ArrayCollection();
        $this->roles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(string $photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPhoneNumber(): ?string
    {
        return $this->phoneNumber;
    }

    public function setPhoneNumber(string $phoneNumber): static
    {
        $this->phoneNumber = $phoneNumber;

        return $this;
    }

    public function getWebpage(): ?string
    {
        return $this->webpage;
    }

    public function setWebpage(string $webpage): static
    {
        $this->webpage = $webpage;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, Account>
     */
    public function getAccounts(): Collection
    {
        return $this->accounts;
    }

    public function addAccount(Account $account): static
    {
        if (!$this->accounts->contains($account)) {
            $this->accounts->add($account);
            $account->setEmployee($this);
        }

        return $this;
    }

    public function removeAccount(Account $account): static
    {
        if ($this->accounts->removeElement($account)) {
            // set the owning side to null (unless already changed)
            if ($account->getEmployee() === $this) {
                $account->setEmployee(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Role>
     */
    public function getRoles(): Collection
    {
        return $this->roles;
    }

    public function addRole(Role $role): static
    {
        if (!$this->roles->contains($role)) {
            $this->roles->add($role);
        }

        return $this;
    }

    public function removeRole(Role $role): static
    {
        $this->roles->removeElement($role);

        return $this;
    }
}
