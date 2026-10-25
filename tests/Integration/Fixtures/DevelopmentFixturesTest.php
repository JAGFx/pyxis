<?php

namespace App\Tests\Integration\Fixtures;

use App\Domain\Account\Entity\Account;
use App\Domain\Assignment\Entity\Assignment;
use App\Domain\Budget\Entity\Budget;
use App\Domain\Budget\Entity\HistoryBudget;
use App\Domain\Entry\Entity\Entry;
use App\Domain\Entry\Entity\EntryFlagEnum;
use App\Domain\PeriodicEntry\Entity\PeriodicEntry;
use App\Fixtures\DevelopmentFixtures;
use App\Tests\Integration\Shared\KernelTestCase;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class DevelopmentFixturesTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        self::getContainer()->get(DevelopmentFixtures::class)->load($this->entityManager);
        $this->entityManager->clear();
    }

    public function testFixturesPreserveTheManualRegressionScenarios(): void
    {
        self::assertSame(2, $this->entityManager->getRepository(Account::class)->count([]));
        self::assertSame(9, $this->entityManager->getRepository(Budget::class)->count([]));
        self::assertSame(4, $this->entityManager->getRepository(HistoryBudget::class)->count([]));
        self::assertSame(3, $this->entityManager->getRepository(Assignment::class)->count([]));
        self::assertSame(29, $this->entityManager->getRepository(Entry::class)->count([]));
        self::assertSame(4, $this->entityManager->getRepository(PeriodicEntry::class)->count([]));

        $livret       = $this->findByName(Account::class, 'Livret A');
        $ldds         = $this->findByName(Account::class, 'LDDS');
        $multiAccount = $this->findByName(Budget::class, 'Scénario - Cash-flow multi-comptes');
        self::assertSame(30000, $multiAccount->getCashFlow($livret));
        self::assertSame(-10000, $multiAccount->getCashFlow($ldds));

        $opposite = $this->findByName(Budget::class, 'Scénario - Cash-flows opposés');
        self::assertSame(0, $opposite->getCashFlow());
        self::assertSame(5000, $opposite->getCashFlow($livret));
        self::assertSame(-5000, $opposite->getCashFlow($ldds));
        self::assertTrue($opposite->hasCashFlowToBalance());
        self::assertSame(30000, $this->findByName(Budget::class, 'Scénario - Entrées à la même seconde')->getCashFlow());

        self::assertSame(150000, $this->findByName(Assignment::class, 'Epargne de précaution')->getBalance());
        $envelope = $this->findByName(Assignment::class, 'Scénario - Enveloppe vacances');
        self::assertSame(30000, $envelope->getBalance());
        self::assertSame(200000, $envelope->getTarget());
        self::assertTrue($this->findByName(Budget::class, 'Budget initial value')->isReadOnly());
        self::assertContains(EntryFlagEnum::HIDDEN, $this->findByName(Entry::class, 'Initial entry spent')->getFlags());

        $forecast = $this->findByName(PeriodicEntry::class, 'Periodic provision');
        self::assertNull($forecast->getAmount());
        self::assertCount(2, $forecast->getBudgets());
    }

    public function testPeriodicScenariosReachTheTargetAndIsolateTheFailure(): void
    {
        $application = new Application(self::$kernel);
        $tester      = new CommandTester($application->find('bugr:periodic-entry:apply'));
        self::assertSame(Command::FAILURE, $tester->execute([]));
        $this->entityManager->clear();

        $envelope = $this->findByName(Assignment::class, 'Scénario - Enveloppe vacances');
        self::assertSame(200000, $envelope->getBalance());
        self::assertFalse($this->findByName(PeriodicEntry::class, 'Scénario - Épargne mensuelle vacances')->isEnabled());
        self::assertNull($this->findByName(PeriodicEntry::class, 'Scénario - Écriture périodique en échec')->getLastExecutionDate());
        self::assertNotNull($this->findByName(PeriodicEntry::class, 'Periodic dépence')->getLastExecutionDate());
        self::assertSame(32, $this->entityManager->getRepository(Entry::class)->count([]));

        // A second run must not apply the successful entries again.
        $tester->execute([]);
        $this->entityManager->clear();
        self::assertSame(32, $this->entityManager->getRepository(Entry::class)->count([]));
        self::assertSame(200000, $this->findByName(Assignment::class, 'Scénario - Enveloppe vacances')->getBalance());
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    private function findByName(string $class, string $name): object
    {
        $entity = $this->entityManager->getRepository($class)->findOneBy(['name' => $name]);
        self::assertNotNull($entity);

        return $entity;
    }
}
