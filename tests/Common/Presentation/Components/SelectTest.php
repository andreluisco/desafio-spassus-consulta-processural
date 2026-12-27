<?php
/**
 * Test for a select linked to its label
 */
test('renders select with its label', function () {
    $field = $this->renderTwigComponent(
        'Select',
        [
            'label' => 'Situação',
            'name' => 'situacao',
        ]
    )
    ->crawler();

    $label = $field->filter('label');
    $select = $field->filter('.input-group select');

    expect($label->text())
            ->toBe('Situação')
        ->and($label->attr('for'))
            ->toBe($select->attr('id'))
        ->and($label->attr('class'))
            ->toBe('form-label')
        ->and($select->attr('id'))
            ->toBe('situacao')
        ->and($select->attr('name'))
            ->toBe('situacao')
        ->and($select->attr('class'))
            ->toBe('form-select');
});

/**
 * Test for the options: value and text, in the same order
 */
test('renders the options', function () {
    $options = $this->renderTwigComponent(
        'Select',
        [
            'label' => 'Situação',
            'name' => 'situacao',
            'options' => [
                '' => 'Todas',
                'em-andamento' => 'Em andamento',
                'baixado' => 'Baixado',
            ],
        ]
    )
    ->crawler()
    ->filter('option');

    $rendered = $options->each(
        fn ($option) => [
            $option->attr('value'),
            $option->text(),
        ]
    );

    expect($rendered)
        ->toBe([
            ['', 'Todas'],
            ['em-andamento', 'Em andamento'],
            ['baixado', 'Baixado'],
        ]);
});

/**
 * Test for the selected option: only one is marked
 */
test('marks the selected option', function () {
    $selected = $this->renderTwigComponent(
        'Select',
        [
            'label' => 'Situação',
            'name' => 'situacao',
            'value' => 'baixado',
            'options' => [
                '' => 'Todas',
                'em-andamento' => 'Em andamento',
                'baixado' => 'Baixado',
            ],
        ]
    )
    ->crawler()
    ->filter('option[selected]');

    expect($selected->extract(['value']))
        ->toBe(['baixado']);
});

/**
 * Test for a label only for screen readers
 */
test('renders select with hidden label', function () {
    $field = $this->renderTwigComponent(
        'Select',
        [
            'label' => 'Ordenar por',
            'name' => 'ordem',
            'hideLabel' => true,
        ]
    )
    ->crawler();

    $label = $field->filter('label');
    $select = $field->filter('select');

    expect($label->text())
            ->toBe('Ordenar por')
        ->and($label->attr('for'))
            ->toBe($select->attr('id'))
        ->and($label->attr('class'))
            ->toBe('visually-hidden');
});

/**
 * Test for the disabled state
 */
test('renders disabled select', function () {
    $select = $this->renderTwigComponent(
        'Select',
        [
            'label' => 'Situação',
            'name' => 'situacao',
            'disabled' => true,
        ]
    )
    ->crawler()
    ->filter('select');

    expect($select->matches(':disabled'))
        ->toBeTrue();
});

/**
 * Test for the error state: message linked to the select
 */
test('renders select with error message', function () {
    $field = $this->renderTwigComponent(
        'Select',
        [
            'label' => 'Situação',
            'name' => 'situacao',
            'error' => 'Escolha uma situação.',
        ]
    )
    ->crawler();

    $select = $field->filter('select');
    $message = $field->filter('.invalid-feedback');

    expect($message->text())
            ->toBe('Escolha uma situação.')
        ->and($message->attr('id'))
            ->toBe('situacao-error')
        ->and($select->attr('aria-describedby'))
            ->toBe('situacao-error')
        ->and($select->attr('aria-invalid'))
            ->toBe('true')
        ->and($select->attr('class'))
            ->toBe('form-select is-invalid');
});

/**
 * Test for a valid select: nothing about errors
 */
test('renders select without error by default', function () {
    $field = $this->renderTwigComponent(
        'Select',
        [
            'label' => 'Situação',
            'name' => 'situacao',
        ]
    )
    ->crawler();

    $select = $field->filter('select');
    $message = $field->filter('.invalid-feedback');

    expect($message->count())
            ->toBe(0)
        ->and($select->attr('aria-invalid'))
            ->toBeNull()
        ->and($select->attr('aria-describedby'))
            ->toBeNull();
});
