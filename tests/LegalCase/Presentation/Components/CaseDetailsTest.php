<?php
/**
 * Test for the case number and its data
 */
test('renders case number and data', function () {
    $details = $this->renderTwigComponent(
        'LegalCase:CaseDetails',
        [
            'number' => '0001234-56.2024.8.19.0001',
            'caseClass' => 'Ação Civil Pública',
            'parties' => 'João da Silva × Município de Vila Nova',
            'situation' => 'andamento',
            'distributedAt' => new DateTimeImmutable('2024-01-10'),
            'movements' => [],
        ]
    )
    ->crawler();

    $labels = $details->filter('dt')
                      ->each(fn ($label) => $label->text());

    $values = $details->filter('dd')
                      ->each(fn ($value) => $value->text());

    expect($details->filter('.case-details-number')->text())
        ->toBe('0001234-56.2024.8.19.0001')
        ->and($labels)
        ->toBe([
            'Classe',
            'Partes',
            'Situação',
            'Distribuição',
        ])
        ->and($values)
        ->toBe([
            'Ação Civil Pública',
            'João da Silva × Município de Vila Nova',
            'Em andamento',
            '10/01/2024',
        ])
        ->and($details->filter('dd .badge')->count())
        ->toBe(1);
});

/**
 * Test for the movements: same order, the first is the current
 */
test('renders case movements', function () {
    $items = $this->renderTwigComponent(
        'LegalCase:CaseDetails',
        [
            'number' => '0001234-56.2024.8.19.0001',
            'caseClass' => 'Ação Civil Pública',
            'parties' => 'João da Silva × Município de Vila Nova',
            'situation' => 'andamento',
            'distributedAt' => new DateTimeImmutable('2024-01-10'),
            'movements' => [
                [
                    'title' => 'Despacho',
                    'date' => new DateTimeImmutable('2026-11-17 14:32'),
                    'description' => 'Proferido despacho.',
                ],
                [
                    'title' => 'Conclusão ao juiz',
                    'date' => new DateTimeImmutable('2026-11-14 09:15'),
                    'description' => 'Conclusos para decisão.',
                ],
            ],
        ]
    )
    ->crawler()
    ->filter('ol > .timeline-item');

    $titles = $items->filter('.timeline-item-title')
                    ->each(fn ($title) => $title->text());

    expect($titles)
            ->toBe([
                'Despacho',
                'Conclusão ao juiz',
            ])
        ->and($items->eq(0)->attr('class'))
            ->toContain('timeline-item-current')
        ->and($items->eq(1)->attr('class'))
            ->not->toContain('timeline-item-current');
});
