<?php

namespace App\Api\Model;

use App\Entity\Employee;

class EmployeeBasicOutput
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public array $roles,
        public array $_links
    ) {}

    public static function fromEntity(Employee $entity, array $links): self
    {
        $roles = [];
        foreach ($entity->getRoles() as $role) {
            $roles[] = $role->getName();
        }
        return new self(
            $entity->getId(),
            $entity->getName(),
            $entity->getEmail(),
            $roles,
            $links,
        );
    }

}