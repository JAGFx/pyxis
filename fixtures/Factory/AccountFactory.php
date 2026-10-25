<?php

namespace App\Fixtures\Factory;

use App\Domain\Account\Entity\Account;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Account>
 */
class AccountFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Account::class;
    }

    protected function defaults(): array
    {
        return [
            'name' => self::faker()->name(),
        ];
    }
}
