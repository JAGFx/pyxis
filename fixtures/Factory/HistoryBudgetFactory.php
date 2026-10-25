<?php

namespace App\Fixtures\Factory;

use App\Domain\Budget\Entity\HistoryBudget;
use DateTimeImmutable;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<HistoryBudget>
 */
final class HistoryBudgetFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return HistoryBudget::class;
    }

    protected function defaults(): array
    {
        return [
            'date'             => DateTimeImmutable::createFromMutable(self::faker()->dateTime()),
            'relativeProgress' => self::faker()->randomFloat(2, 0, 1),
            'spent'            => self::faker()->numberBetween(0, 100000),
            'amount'           => self::faker()->numberBetween(10000, 200000),
            'budget'           => BudgetFactory::new(),
        ];
    }
}
