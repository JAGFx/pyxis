<?php

namespace App\Fixtures\Factory;

use App\Domain\Budget\Entity\Budget;
use DateTimeImmutable;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Budget>
 */
final class BudgetFactory extends PersistentObjectFactory
{
    protected function defaults(): array
    {
        return [
            'amount'    => self::faker()->numberBetween(1, 1000000),
            'createdAt' => DateTimeImmutable::createFromMutable(self::faker()->dateTime()),
            'name'      => self::faker()->text(),
            'updatedAt' => DateTimeImmutable::createFromMutable(self::faker()->dateTime()),
        ];
    }

    public static function class(): string
    {
        return Budget::class;
    }
}
