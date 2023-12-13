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
        #[Assert\Regex(
            pattern: '/^\d{4}-\d{2}-\d{2}$/',
            message: 'Date must be in the format YYYY-MM-DD.',
        )]
        public string $expirationDate,
    ) {}

    #[Assert\IsTrue(message: 'The expiration date must be in the future.')]
    public function isExpirationDateInFuture(): bool
    {
        $expirationDate = new DateTime($this->expirationDate);
        $now = new DateTime();

        return $expirationDate > $now;
    }

    public function toEntity(Account $account = new Account()): Account
    {
        $account->setUsername($this->username);
        $account->setPassword($this->password);
        $account->setExpirationDate(new DateTime($this->expirationDate));
        return $account;
    }
}