<?php

use App\LegalCase\Domain\Processo;
use App\LegalCase\Infrastructure\Fixtures\ProcessoFixtures;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\BrowserKit\Cookie;

beforeEach(function () {
    $this->client = static::createClient();

    $this->entityManager = static::getContainer()
        ->get(EntityManagerInterface::class);

    $this->entityManager->beginTransaction();

    (new ProcessoFixtures())->load($this->entityManager);
});

/**
 * Nothing stays in the test database
 */
afterEach(function () {
    $this->entityManager->rollback();
});

/**
 * Test for the cookie: only its cases are in the list,
 * and unknown numbers are ignored
 */
test('shows the favorite cases', function () {
    $cases = $this->entityManager
        ->getRepository(Processo::class)
        ->findBy([], limit: 2);

    $numbers = array_map(
        fn (Processo $case) => $case->number,
        $cases
    );

    $this->entityManager->clear();

    $this->client->getCookieJar()->set(new Cookie(
        'favoritos',
        implode('_', [...$numbers, 'unknown'])
    ));

    $page = $this->client->request('GET', '/favoritos');

    $found = $page->filter('.result-item th')
                  ->each(fn ($number) => $number->text());

    sort($numbers);
    sort($found);

    expect($page->filter('h1')->text())
            ->toBe('Meus favoritos')
        ->and($found)
            ->toBe($numbers)
        ->and($page->filter('.nav-link.active')->text())
            ->toBe('Favoritos');
});

/**
 * Test for no favorites: message with a link to the search
 */
test('shows the empty message', function () {
    $page = $this->client->request('GET', '/favoritos');

    $empty = $page->filter('[data-favorites-target="empty"]');
    $list = $page->filter('[data-favorites-target="list"]');

    expect($empty->attr('hidden'))
            ->toBeNull()
        ->and($empty->filter('a')->attr('href'))
            ->toBe('/')
        ->and($list->attr('hidden'))
            ->not->toBeNull();
});
