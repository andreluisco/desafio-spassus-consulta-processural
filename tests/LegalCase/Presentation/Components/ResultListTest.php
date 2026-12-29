<?php

use App\LegalCase\Domain\Assunto;
use App\LegalCase\Domain\Classe;
use App\LegalCase\Domain\Parte;
use App\LegalCase\Domain\Polo;
use App\LegalCase\Domain\Processo;
use App\LegalCase\Domain\Situacao;
use App\LegalCase\Domain\TipoMovimento;
use App\LegalCase\Domain\TipoParte;

function fakeCase(string $number): Processo
{
    $case = new Processo(
        $number,
        new Classe('Ação Civil Pública'),
        new Assunto('Responsabilidade Civil'),
        Situacao::EmAndamento,
        new DateTimeImmutable('2024-01-10'),
    );

    $case->addParty(
        new Parte('João da Silva', TipoParte::PessoaFisica, '1'),
        Polo::Autor
    );

    $case->addMovement(
        new TipoMovimento('Despacho'),
        new DateTimeImmutable('2026-11-17 14:32'),
        'Proferido despacho.'
    );

    return $case;
}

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
                fakeCase('0001234-56.2024.8.19.0001'),
                fakeCase('0004321-65.2023.8.19.0002'),
            ],
        ]
    )
    ->crawler()
    ->filter('table');

    $columns = $table->filter('thead th')
                     ->each(fn ($column) => $column->text());

    $numbers = $table->filter('tbody .result-item th')
                     ->each(fn ($number) => $number->text());

    $cells = $table->filter('.result-item')
                   ->first()
                   ->filter('td')
                   ->each(fn ($cell) => $cell->text());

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
            ])
        ->and($cells)
            ->toBe([
                'João da Silva',
                'Ação Civil Pública',
                'Em andamento',
                'Despacho 17/11/2026 14:32',
                'Detalhes Favoritar processo 0001234-56.2024.8.19.0001',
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
        ->and($select->attr('form'))
            ->toBe('search-filters')
        ->and($select->attr('data-action'))
            ->toBe('search#sort')
        ->and($select->filter('option[selected]')->text())
            ->toBe($selected);
})->with([
    [[], 'Última movimentação'],
    [['sort' => 'partes'], 'Partes'],
]);

/**
 * Test for another context: the favorites page has its own
 * title and no sort
 */
test('renders another title, without sort', function () {
    $list = $this->renderTwigComponent(
        'LegalCase:ResultList',
        [
            'total' => 0,
            'cases' => [],
            'title' => 'Favoritos',
            'sortable' => false,
        ]
    )
    ->crawler();

    expect($list->filter('h2')->text())
            ->toBe('Favoritos')
        ->and($list->filter('select')->count())
            ->toBe(0);
});
