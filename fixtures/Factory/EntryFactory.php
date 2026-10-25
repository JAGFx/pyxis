<?php

namespace App\Fixtures\Factory;

use App\Domain\Entry\Entity\Entry;
use DateTimeImmutable;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Entry>
 */
final class EntryFactory extends PersistentObjectFactory
{
    protected function defaults(): array
    {
        return [
            'amount'    => self::faker()->numberBetween(-1000000, 1000000),
            'createdAt' => DateTimeImmutable::createFromMutable(self::faker()->dateTime()),
            'name'      => self::faker()->text(),
            'updatedAt' => DateTimeImmutable::createFromMutable(self::faker()->dateTime()),
        ];
    }

    public static function class(): string
    {
        return Entry::class;
    }
}
