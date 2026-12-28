<?php
/**
 * Test for the filter fields: empty by default
 */
test('renders search filters', function () {
    $form = $this->renderTwigComponent(
        'LegalCase:SearchFilters'
    )
    ->crawler()
    ->filter('form[role="search"]');

    $labels = $form->filter('label')
                   ->each(fn ($label) => $label->text());

    $options = $form->filter('select option')
                    ->each(fn ($option) => $option->text());

    expect($form->attr('method'))
            ->toBe('get')
        ->and($labels)
            ->toBe([
                'Número do processo',
                'Parte',
                'Situação',
            ])
        ->and($options)
            ->toBe([
                'Todas',
                'Em andamento',
                'Aguardando ato',
                'Baixado',
            ])
        ->and($form->filter('option[selected]')->text())
            ->toBe('Todas');
});

/**
 * Test for the filters in use: the fields keep their values
 */
test('keeps the filter values', function () {
    $form = $this->renderTwigComponent(
        'LegalCase:SearchFilters',
        [
            'number' => '0001234',
            'party' => 'Maria',
            'situation' => 'baixado',
        ]
    )
    ->crawler();

    expect($form->filter('[name="numero"]')->attr('value'))
            ->toBe('0001234')
        ->and($form->filter('[name="parte"]')->attr('value'))
            ->toBe('Maria')
        ->and($form->filter('option[selected]')->text())
            ->toBe('Baixado');
});

/**
 * Test for the buttons: "Buscar" sends the form,
 * "Limpar filtros" calls the search controller
 */
test('renders search and clear buttons', function () {
    $buttons = $this->renderTwigComponent(
        'LegalCase:SearchFilters'
    )
    ->crawler()
    ->filter('.search-filters-actions button');

    $search = $buttons->eq(0);
    $clear = $buttons->eq(1);

    expect($search->text())
            ->toBe('Buscar')
        ->and($search->attr('type'))
            ->toBe('submit')
        ->and($search->closest('form')->attr('data-action'))
            ->toBe('search#submit')
        ->and($clear->text())
            ->toBe('Limpar filtros')
        ->and($clear->attr('type'))
            ->toBe('button')
        ->and($clear->attr('data-action'))
            ->toBe('search#clear');
});

/**
 * Test for the mobile accordion: closed, its header opens the fields
 */
test('renders closed accordion', function () {
    $form = $this->renderTwigComponent(
        'LegalCase:SearchFilters'
    )
    ->crawler();

    $header = $form->filter('h2 button');
    $fields = $form->filter('.collapse');

    expect($header->text())
            ->toBe('Filtros de consulta')
        ->and($header->attr('type'))
            ->toBe('button')
        ->and($header->attr('data-bs-toggle'))
            ->toBe('collapse')
        ->and($header->attr('data-bs-target'))
            ->toBe('#' . $fields->attr('id'))
        ->and($header->attr('aria-controls'))
            ->toBe($fields->attr('id'))
        ->and($header->attr('aria-expanded'))
            ->toBe('false')
        ->and($fields->attr('class'))
            ->not->toContain('show')
        ->and($fields->filter('label')->count())
            ->toBe(3);
});
