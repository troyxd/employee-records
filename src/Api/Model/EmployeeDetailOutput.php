<?php

namespace App\Api\Model;

use App\Entity\Employee;
use Doctrine\Common\Collections\Collection;

class EmployeeDetailOutput
{
    /**
     * @param array<string, string> $_links
     */
    public function __construct(
        public string $name,
        public string $photo,
        public string $email,
        public string $phoneNumber,
        public string $webpage,
        public string $description,
        public Collection $accounts,
        public Collection $roles,
        public array $_links,
    ) {}

    /**
     * @param array<string, string> $links
     */
    public static function fromEntity(Employee $entity, array $links): self
    {
        return new self(
            $entity->getName(),
            $entity->getPhoto(),
            $entity->getEmail(),
            $entity->getPhoneNumber(),
            $entity->getWebpage(),
            $entity->getDescription(),
            $entity->getAccounts(),
            $entity->getRoles(),
            $links,
        );
    }



}