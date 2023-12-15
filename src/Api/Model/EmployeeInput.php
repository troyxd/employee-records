<?php

namespace App\Api\Model;

use App\Entity\Employee;
use JMS\Serializer\Annotation as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

class EmployeeInput
{
    public function __construct(
        #[Assert\NotBlank(message: 'Name cannot be blank.')]
        #[Assert\Length(
            min: 3,
            max: 100,
            minMessage: 'Name must be at least {{ limit }} characters long.',
            maxMessage: 'Name cannot be longer than {{ limit }} characters long.'
        )]
        public string $name,

        #[Assert\NotBlank(message: 'Photo url cannot be blank.')]
        #[Assert\Url(
            message: '{{ value }} must be a valid URL.',
            protocols: ['http', 'https', 'ftp']
        )]
        public string $photo,

        #[Assert\NotBlank(message: 'Email cannot be blank.')]
        #[Assert\Email(
            message: '"{{ value }}" is not a valid email.',
            mode: 'html5-allow-no-tld'
        )]
        public string $email,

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
        public string $phoneNumber,

        #[Assert\NotBlank(message: 'Webpage cannot be blank.')]
        #[Assert\Length(
            max: 100,
            maxMessage: 'Webpage cannot be longer than {{ limit }} characters long.'
        )]
        public string $webpage,

        #[Assert\NotBlank(message: 'Description cannot be blank.')]
        #[Assert\Length(
            min: 10,
            max: 1000,
            minMessage: 'Description must be at least {{ limit }} characters long.',
            maxMessage: 'Description cannot be longer than {{ limit }} characters long.',
        )]
        public string $description,

        #[Serializer\Type('array<int>')]
        #[Assert\Type(
            type: 'array',
            message: 'Roles must be an array.',
        )]
        #[Assert\All(
            constraints: [
                new Assert\Type(
                    type: 'integer',
                    message: 'Each role ID must be an integer.'
                )
            ]
        )]
        public array $roles,
    ) {}
    public function toEntity(Employee $employee = new Employee()): Employee
    {
        $employee->setName($this->name);
        $employee->setPhoto($this->photo);
        $employee->setEmail($this->email);
        $employee->setPhoneNumber($this->phoneNumber);
        $employee->setWebpage($this->webpage);
        $employee->setDescription($this->description);
        return $employee;
    }

}