<?php

namespace App\Api\Model;

use App\Entity\Employee;
use Doctrine\Common\Collections\Collection;

class EmployeeBasicOutput
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public Collection $roles,
        public array $_links
    ) {}

    public static function fromEntity(Employee $entity, array $links): self
    {
        return new self(
            $entity->getId(),
            $entity->getName(),
            $entity->getEmail(),
            $entity->getRoles(),
            $links,
        );
    }

}