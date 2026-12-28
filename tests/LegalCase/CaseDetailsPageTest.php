<?php

use App\LegalCase\Domain\Processo;
use App\LegalCase\Infrastructure\Fixtures\ProcessoFixtures;
use Doctrine\ORM\EntityManagerInterface;

beforeEach(function () {
    $this->client = static::createClient();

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
 * Test for the drawer content: only the details,
 * without the rest of the page
 */
test('shows the case details', function () {
    (new ProcessoFixtures())->load($this->entityManager);

    $case = $this->entityManager
        ->getRepository(Processo::class)
        ->findOneBy([]);

    $number = $case->number;
    $movements = $case->movements->count();

    $this->entityManager->clear();

    $details = $this->client->request(
        'GET',
        '/processos/' . $number
    );

    $this->assertResponseIsSuccessful();

    expect($details->filter('.case-details-number')->text())
            ->toBe($number)
        ->and($details->filter('ol > li'))
            ->toHaveCount($movements)
        ->and($details->filter('nav'))
            ->toHaveCount(0);
});

test('returns 404 for an unknown case', function () {
    $this->client->request('GET', '/processos/123');

    $this->assertResponseStatusCodeSame(404);
});
