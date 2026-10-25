<?php

namespace App\Fixtures\Story;

use App\Domain\Entry\Entity\EntryFlagEnum;
use App\Fixtures\Factory\AccountFactory;
use App\Fixtures\Factory\AssignmentFactory;
use App\Fixtures\Factory\BudgetFactory;
use App\Fixtures\Factory\EntryFactory;
use App\Fixtures\Factory\HistoryBudgetFactory;
use App\Fixtures\Factory\PeriodicEntryFactory;
use DateTimeImmutable;
use Zenstruck\Foundry\Story;

/**
 * Development data and manual regression scenarios. All amounts are in cents.
 * Fixed amounts make the scenarios reproducible; dates follow the current year.
 */
final class DevelopmentStory extends Story
{
    public function build(): void
    {
        $now      = new DateTimeImmutable();
        $lastYear = new DateTimeImmutable('first day of january last year 14:00:00');
        $livret   = AccountFactory::createOne(['name' => 'Livret A']);
        $ldds     = AccountFactory::createOne(['name' => 'LDDS']);

        $budgets  = BudgetFactory::new(['createdAt' => $now, 'updatedAt' => null]);
        $disabled = $budgets->create(['name' => 'Budget disabled', 'amount' => 30000, 'enabled' => false]);
        $over     = $budgets->create(['name' => 'Budget Over', 'amount' => 20000]);
        $full     = $budgets->create(['name' => 'Budget full', 'amount' => 20000]);
        $empty    = $budgets->create(['name' => 'Budget empty', 'amount' => 40000]);
        $current  = $budgets->create(['name' => 'Budget current year', 'amount' => 100000]);
        $initial  = $budgets->create(['name' => 'Budget initial value', 'amount' => 0, 'readOnly' => true]);

        $histories = HistoryBudgetFactory::new(['date' => $lastYear, 'amount' => 20000, 'spent' => null]);
        $histories->create(['budget' => $over, 'relativeProgress' => 250, 'spent' => 50000]);
        $histories->create(['budget' => $full, 'relativeProgress' => 100, 'spent' => 20000]);
        $histories->create(['budget' => $empty, 'relativeProgress' => 0]);
        $histories->create([
            'budget'           => $current,
            'relativeProgress' => 0,
            'date'             => $lastYear->modify('-1 year'),
        ]);

        $precaution = AssignmentFactory::createOne([
            'name' => 'Epargne de précaution', 'amount' => 160000, 'account' => $ldds,
        ]);

        $entries = EntryFactory::new(['createdAt' => $now, 'updatedAt' => null, 'account' => $livret]);
        $entries->create([
            'name' => 'Initial entry spent', 'amount' => 500000, 'flags' => [EntryFlagEnum::HIDDEN],
        ]);
        $entries->create([
            'name'  => 'Initial entry budget', 'amount' => 200000, 'budget' => $initial,
            'flags' => [EntryFlagEnum::HIDDEN],
        ]);
        $entries->create([
            'name'  => 'Initial entry LDDS', 'amount' => 260000, 'account' => $ldds,
            'flags' => [EntryFlagEnum::HIDDEN],
        ]);
        $entries->create([
            'name' => 'Entry budget over', 'amount' => -50000, 'budget' => $over, 'createdAt' => $lastYear,
        ]);
        $entries->create([
            'name' => 'Entry budget full', 'amount' => -20000, 'budget' => $full, 'createdAt' => $lastYear,
        ]);
        $entries->create([
            'name' => 'Entry budget full forecast', 'amount' => 20000, 'budget' => $full, 'createdAt' => $lastYear,
        ]);
        for ($i = 1; $i <= 7; ++$i) {
            $entries->create(['name' => 'Dépense courante ' . $i, 'amount' => ($i - 4) * 3000]);
            $entries->create([
                'name' => 'Provision courante ' . $i, 'amount' => ($i - 4) * 3000, 'budget' => $current,
            ]);
        }

        $periodicEntries = PeriodicEntryFactory::new([
            'createdAt'     => $now, 'updatedAt' => null,
            'executionDate' => $now->setTime(0, 0), 'account' => $livret,
        ]);
        $periodicEntries->create(['name' => 'Periodic dépence', 'amount' => 15000]);
        $periodicEntries->create([
            'name' => 'Periodic provision', 'amount' => null, 'budgets' => [$disabled, $full],
        ]);

        // Each account must be balanced separately, even when the global cash flow is zero.
        $multiAccount = $budgets->create(['name' => 'Scénario - Cash-flow multi-comptes', 'amount' => 60000]);
        $opposite     = $budgets->create(['name' => 'Scénario - Cash-flows opposés', 'amount' => 60000]);
        $sameSecond   = $budgets->create(['name' => 'Scénario - Entrées à la même seconde', 'amount' => 60000]);
        $entries->create([
            'name'   => 'Scénario - multi-comptes Livret A', 'amount' => 30000,
            'budget' => $multiAccount, 'createdAt' => $lastYear,
        ]);
        $entries->create([
            'name'   => 'Scénario - multi-comptes LDDS', 'amount' => -10000,
            'budget' => $multiAccount, 'account' => $ldds, 'createdAt' => $lastYear,
        ]);
        $entries->create([
            'name'   => 'Scénario - opposés Livret A', 'amount' => 5000,
            'budget' => $opposite, 'createdAt' => $lastYear,
        ]);
        $entries->create([
            'name'   => 'Scénario - opposés LDDS', 'amount' => -5000,
            'budget' => $opposite, 'account' => $ldds, 'createdAt' => $lastYear,
        ]);
        $entries->create([
            'name'    => 'Scénario - Dépense sur épargne de précaution', 'amount' => -10000,
            'account' => $ldds, 'assignment' => $precaution, 'createdAt' => $now->modify('-2 days'),
        ]);

        // 300 € / 2000 € (15%); the periodic entry reaches the target and disables itself.
        $envelope = AssignmentFactory::createOne([
            'name' => 'Scénario - Enveloppe vacances', 'amount' => 0, 'target' => 200000, 'account' => $livret,
        ]);
        $entries->create([
            'name'       => 'Scénario - Versement enveloppe vacances', 'amount' => 30000,
            'assignment' => $envelope, 'createdAt' => $now->modify('-1 day'),
        ]);
        $periodicEntries->create([
            'name'       => 'Scénario - Épargne mensuelle vacances', 'amount' => 170000,
            'assignment' => $envelope, 'disableWhenTargetReached' => true,
        ]);

        // Equal timestamps must still produce a 300 € cash flow, not 100 €.
        for ($i = 1; $i <= 3; ++$i) {
            $entries->create([
                'name'   => 'Scénario - même seconde ' . $i, 'amount' => 10000,
                'budget' => $sameSecond, 'createdAt' => $lastYear,
            ]);
        }

        // A validation failure must not stop the other periodic entries.
        $negative = AssignmentFactory::createOne([
            'name' => 'Scénario - Assignment négatif', 'amount' => -100000, 'account' => $ldds,
        ]);
        $periodicEntries->create([
            'name'    => 'Scénario - Écriture périodique en échec', 'amount' => 10000,
            'account' => $ldds, 'assignment' => $negative,
        ]);
    }
}
