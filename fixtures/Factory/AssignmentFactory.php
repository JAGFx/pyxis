<?php

namespace App\Fixtures\Factory;

use App\Domain\Assignment\Entity\Assignment;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Assignment>
 */
class AssignmentFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Assignment::class;
    }

    protected function defaults(): array
    {
        return [
            'name'    => self::faker()->words(3, true),
            'amount'  => self::faker()->numberBetween(1000, 100000),
            'account' => AccountFactory::new(),
        ];
    }
}
