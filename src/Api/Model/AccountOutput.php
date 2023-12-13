<?php

namespace App\Api\Model;

use App\Entity\Account;

class AccountOutput
{
    /**
     * @param array<string, string> $_links
     */
    public function __construct(
        public int $id,
        public string $username,
        public string $password,
        public string $expirationDate,
        public array $_links
    ) {}

    /**
     * @param array<string, string> $links
     */
    public static function fromEntity(Account $account, array $links): self
    {
        return new self(
            $account->getId(),
            $account->getUsername(),
            $account->getPassword(),
            $account->getExpirationDate()->format('Y-m-d'),
            $links,
        );
    }


}