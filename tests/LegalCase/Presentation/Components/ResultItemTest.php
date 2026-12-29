<?php
use Symfony\Component\DomCrawler\Crawler;

/**
 * Test for the data of a result: one table row
 */
test('renders result item', function () {
    $row = $this->renderTwigComponent(
        'LegalCase:ResultItem',
        [
            'number' => '0001234-56.2024.8.19.0001',
            'parties' => 'João da Silva × Município de Vila Nova',
            'caseClass' => 'Ação Civil Pública',
            'situation' => 'andamento',
            'lastMovement' => [
                'title' => 'Despacho',
                'date' => new DateTimeImmutable('2026-11-17 14:32'),
            ],
        ]
    );

    // HTML only accepts a row inside a table
    $item = (new Crawler('<table>' . $row . '</table>'))
        ->filter('tr.result-item');

    $cells = $item->filter('td')
                  ->each(fn ($cell) => $cell->text());

    expect($item->filter('th[scope="row"]')->text())
            ->toBe('0001234-56.2024.8.19.0001')
        ->and($cells)
            ->toBe([
                'João da Silva × Município de Vila Nova',
                'Ação Civil Pública',
                'Em andamento',
                'Despacho 17/11/2026 14:32',
                'Detalhes Favoritar processo 0001234-56.2024.8.19.0001',
            ]);
});

/**
 * Test for the buttons that open the details drawer:
 * the case number and "Detalhes"
 */
test('opens the case details', function () {
    $row = $this->renderTwigComponent(
        'LegalCase:ResultItem',
        [
            'number' => '0001234-56.2024.8.19.0001',
            'parties' => 'João da Silva × Município de Vila Nova',
            'caseClass' => 'Ação Civil Pública',
            'situation' => 'andamento',
            'lastMovement' => [
                'title' => 'Despacho',
                'date' => new DateTimeImmutable('2026-11-17 14:32'),
            ],
        ]
    );

    // HTML only accepts a row inside a table
    $item = new Crawler('<table>' . $row . '</table>');

    $number = $item->filter('th button');
    $details = $item->filter('td button');

    expect($number->attr('data-bs-toggle'))
            ->toBe('offcanvas')
        ->and($number->attr('data-bs-target'))
            ->toBe('#case-details')
        ->and($details->attr('data-bs-toggle'))
            ->toBe('offcanvas')
        ->and($details->attr('data-bs-target'))
            ->toBe('#case-details')
        ->and($number->attr('data-case-details-url'))
            ->toBe('/processos/0001234-56.2024.8.19.0001')
        ->and($details->attr('data-case-details-url'))
            ->toBe('/processos/0001234-56.2024.8.19.0001')
        ->and($details->attr('aria-label'))
            ->toBe(
                'Ver detalhes do processo 0001234-56.2024.8.19.0001'
            );
});
