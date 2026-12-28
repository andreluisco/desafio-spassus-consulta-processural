<?php

use App\LegalCase\Domain\Processo;
use App\LegalCase\Infrastructure\Fixtures\ProcessoFixtures;
use Doctrine\ORM\EntityManagerInterface;

beforeEach(function () {
    $this->entityManager = static::getContainer()
        ->get(EntityManagerInterface::class);

    $this->entityManager->beginTransaction();
});

/**
 * Nothing stays in the test database
 */
afterEach(function () {
    $this->entityManager->rollback();
});

/**
 * Test for the minimum data of the challenge:
 * 12 cases, 3 situations and 3 movements in each case
 */
test('loads the fictitious cases', function () {
    (new ProcessoFixtures())->load($this->entityManager);

    $this->entityManager->clear();

    $cases = $this->entityManager
        ->getRepository(Processo::class)
        ->findAll();

    $situations = array_unique(array_map(
        fn (Processo $case) => $case->situation->value,
        $cases
    ));

    $movements = array_map(
        fn (Processo $case) => $case->movements->count(),
        $cases
    );

    expect($cases)
            ->toHaveCount(12)
        ->and($situations)
            ->toHaveCount(3)
        ->and(min($movements))
            ->toBeGreaterThanOrEqual(3);
});
