<?php
/**
 * Test for the title and the total of results
 */
test('renders result list title and total', function (
    int $total,
    string $text
) {
    $list = $this->renderTwigComponent(
        'LegalCase:ResultList',
        [
            'total' => $total,
            'cases' => [],
        ]
    )
    ->crawler()
    ->filter('section.result-list');

    $title = $list->filter('h2');

    expect($title->text())
            ->toBe('Resultados')
        ->and($list->attr('aria-labelledby'))
            ->toBe($title->attr('id'))
        ->and($list->filter('.result-list-total')->text())
            ->toBe($text);
})->with([
    [0, '0 processos'],
    [1, '1 processo'],
    [12, '12 processos'],
]);

/**
 * Test for the table: one header per column, one row per case
 */
test('renders one row per case', function () {
    $table = $this->renderTwigComponent(
        'LegalCase:ResultList',
        [
            'total' => 2,
            'cases' => [
                [
                    'number' => '0001234-56.2024.8.19.0001',
                    'parties' => 'João da Silva × Município de Vila Nova',
                    'caseClass' => 'Ação Civil Pública',
                    'situation' => 'andamento',
                    'lastMovement' => [
                        'title' => 'Despacho',
                        'date' => new DateTimeImmutable('2026-11-17 14:32'),
                    ],
                ],
                [
                    'number' => '0004321-65.2023.8.19.0002',
                    'parties' => 'Maria Fictícia × Empresa Exemplo',
                    'caseClass' => 'Procedimento Comum',
                    'situation' => 'baixado',
                    'lastMovement' => [
                        'title' => 'Baixa definitiva',
                        'date' => new DateTimeImmutable('2026-10-02 11:20'),
                    ],
                ],
            ],
        ]
    )
    ->crawler()
    ->filter('table');

    $columns = $table->filter('thead th')
                     ->each(fn ($column) => $column->text());

    $numbers = $table->filter('tbody .result-item th')
                     ->each(fn ($number) => $number->text());

    expect($columns)
            ->toBe([
                'Processo',
                'Partes',
                'Classe',
                'Situação',
                'Última movimentação',
                'Ações',
            ])
        ->and($numbers)
            ->toBe([
                '0001234-56.2024.8.19.0001',
                '0004321-65.2023.8.19.0002',
            ]);
});

/**
 * Test for the "Ordenar por" select: latest movement by default
 */
test('renders sort select', function (
    array $props,
    string $selected
) {
    $list = $this->renderTwigComponent(
        'LegalCase:ResultList',
        [
            'total' => 0,
            'cases' => [],
            ...$props,
        ]
    )
    ->crawler();

    $select = $list->filter('select');

    $label = $list->filter(
        'label[for="' . $select->attr('id') . '"]'
    );

    $options = $select->filter('option')
                      ->each(fn ($option) => $option->text());

    expect($label->text())
            ->toBe('Ordenar por')
        ->and($options)
            ->toBe([
                'Última movimentação',
                'Processo',
                'Partes',
            ])
        ->and($select->filter('option[selected]')->text())
            ->toBe($selected);
})->with([
    [[], 'Última movimentação'],
    [['sort' => 'partes'], 'Partes'],
]);
