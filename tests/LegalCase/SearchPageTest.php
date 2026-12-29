<?php

use App\LegalCase\Infrastructure\Fixtures\ProcessoFixtures;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Page with the 12 fictitious cases, 4 of each situation
 */
beforeEach(function () {
    $this->client = static::createClient();

    $this->entityManager = static::getContainer()
        ->get(EntityManagerInterface::class);

    $this->entityManager->beginTransaction();

    (new ProcessoFixtures())->load($this->entityManager);

    $this->entityManager->clear();
});

/**
 * Nothing stays in the test database
 */
afterEach(function () {
    $this->entityManager->rollback();
});

it('opens search page', function () {
    $this->client->request('GET', '/');

    $this->assertResponseIsSuccessful();
    $this->assertSelectorTextSame('h1', 'Consulta de processos');
});

/**
 * Test for the results and indicators: both follow
 * the filters in the URL
 */
test('shows cases and indicators', function (
    string $url,
    int $results,
    array $indicators
) {
    $page = $this->client->request('GET', $url);

    $values = $page->filter('.indicator-card-value')
                   ->each(fn ($value) => $value->text());

    expect($page->filter('.result-item'))
            ->toHaveCount($results)
        ->and($values)
            ->toBe($indicators);
})->with([
    'all' => [
        '/',
        12,
        ['12', '4', '4', '4'],
    ],
    'one situation' => [
        '/?situacao=baixado',
        4,
        ['4', '0', '0', '4'],
    ],
    'unknown situation' => [
        '/?situacao=xyz&ordenar=xyz',
        12,
        ['12', '4', '4', '4'],
    ],
]);

/**
 * Test for the filters in use: the page keeps them
 */
test('keeps the filters after the search', function () {
    $page = $this->client->request(
        'GET',
        '/?numero=8.19&parte=ltda&situacao=andamento&ordenar=partes'
    );

    $selected = $page->filter('option[selected]')
                     ->each(fn ($option) => $option->text());

    expect($page->filter('[name="numero"]')->attr('value'))
            ->toBe('8.19')
        ->and($page->filter('[name="parte"]')->attr('value'))
            ->toBe('ltda')
        ->and($selected)
            ->toBe(['Em andamento', 'Partes']);
});

/**
 * Test for a search without results: message, no table
 */
test('shows the empty state', function () {
    $page = $this->client->request('GET', '/?parte=ninguem');

    expect($page->filter('main .state-message-title')->text())
            ->toBe('Nenhum processo encontrado')
        ->and($page->filter('.result-list'))
            ->toHaveCount(0);
});
