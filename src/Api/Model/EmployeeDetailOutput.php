<?php

namespace App\Api\Model;

use App\Entity\Employee;

class EmployeeDetailOutput
{
    /**
     * @param array<string, string> $_links
     */
    public function __construct(
        public int $id,
        public string $name,
        public string $photo,
        public string $email,
        public string $phoneNumber,
        public string $webpage,
        public string $description,
        public array $roles,
        public array $_links,
    ) {}

    /**
     * @param array<string, string> $links
     */
    public static function fromEntity(Employee $entity, array $links): self
    {
        $roles = [];
        foreach ($entity->getRoles() as $role) {
            $roles[] = $role->getName();
        }

        return new self(
            $entity->getId(),
            $entity->getName(),
            $entity->getPhoto(),
            $entity->getEmail(),
            $entity->getPhoneNumber(),
            $entity->getWebpage(),
            $entity->getDescription(),
            $roles,
            $links,
        );
    }



}