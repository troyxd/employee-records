<?php

namespace App\Api\Model;

use App\Entity\Account;
use Symfony\Component\Validator\Constraints as Assert;
use DateTime;

class AccountIntput
{
    public function __construct(
        #[Assert\NotBlank(message: 'The username cannot be blank.')]
        #[Assert\Length(min: 3, max: 50)]
        #[Assert\NoSuspiciousCharacters]
        public string $username,

        #[Assert\NotBlank(message: 'The password cannot be blank.')]
        #[Assert\Length(min: 8, max: 100)]
        public string $password,

        #[Assert\NotBlank(message: 'The expiration date cannot be blank.')]
        #[Assert\Type(
            type: 'DateTimeInterface',
            message: 'Date must be in the format YYYY-MM-DD.',
        )]
        #[Assert\GreaterThan(
            value: 'today',
            message: 'The expiration date must be in the future.',
        )]
        public string $expirationDate,
    ) {}

    public function toEntity(Account $account = new Account()): Account
    {
        $account->setUsername($this->username);
        $account->setPassword($this->password);
        $account->setExpirationDate(new DateTime($this->expirationDate));
        return $account;
    }
}