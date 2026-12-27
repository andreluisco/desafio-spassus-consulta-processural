<?php
/**
 * Test for a text input linked to its label
 */
test('renders input with its label', function () {
    $field = $this->renderTwigComponent(
        'InputText',
        [
            'label' => 'Parte',
            'name' => 'parte',
        ]
    )
    ->crawler();

    $label = $field->filter('label');
    $input = $field->filter('input');

    expect($label->text())
            ->toBe('Parte')
        ->and($label->attr('for'))
            ->toBe($input->attr('id'))
        ->and($label->attr('class'))
            ->toBe('form-label')
        ->and($input->attr('id'))
            ->toBe('parte')
        ->and($input->attr('name'))
            ->toBe('parte')
        ->and($input->attr('type'))
            ->toBe('text')
        ->and($input->attr('class'))
            ->toBe('form-control');
});

/**
 * Test for a text input with placeholder
 */
test('renders input with placeholder', function () {
    $input = $this->renderTwigComponent(
        'InputText',
        [
            'label' => 'Parte',
            'name' => 'parte',
            'placeholder' => 'Nome da parte',
        ]
    )
    ->crawler()
    ->filter('input');

    expect($input->attr('placeholder'))
        ->toBe('Nome da parte');
});

/**
 * Test for a text input already filled
 */
test('renders input with value', function () {
    $input = $this->renderTwigComponent(
        'InputText',
        [
            'label' => 'Parte',
            'name' => 'parte',
            'value' => 'Maria Fictícia',
        ]
    )
    ->crawler()
    ->filter('input');

    expect($input->attr('value'))
        ->toBe('Maria Fictícia');
});

/**
 * Test for HTML typed by the user: it must stay as text
 */
test('escapes HTML in the value', function () {
    $typed = '"><script>alert(1)</script>';

    $field = $this->renderTwigComponent(
        'InputText',
        [
            'label' => 'Parte',
            'name' => 'parte',
            'value' => $typed,
        ]
    )
    ->crawler();

    expect($field->filter('script')->count())
            ->toBe(0)
        ->and($field->filter('input')->attr('value'))
            ->toBe($typed);
});

/**
 * Test for a text input with an icon on the left
 */
test('renders input with icon', function () {
    $group = $this->renderTwigComponent(
        'InputText',
        [
            'label' => 'Parte',
            'name' => 'parte',
            'icon' => 'search',
        ]
    )
    ->crawler()
    ->filter('.input-group');

    $icon = $group->filter('.input-group-text i');
    $last = $group->children()->last();

    expect($icon->attr('class'))
            ->toBe('bi bi-search')
        ->and($icon->attr('aria-hidden'))
            ->toBe('true')
        ->and($last->nodeName())
            ->toBe('input');
});

/**
 * Test for the disabled state
 */
test('renders disabled input', function () {
    $input = $this->renderTwigComponent(
        'InputText',
        [
            'label' => 'Parte',
            'name' => 'parte',
            'disabled' => true,
        ]
    )
    ->crawler()
    ->filter('input');

    expect($input->matches(':disabled'))
        ->toBeTrue();
});

/**
 * Test for the error state: message linked to the input
 */
test('renders input with error message', function () {
    $field = $this->renderTwigComponent(
        'InputText',
        [
            'label' => 'Parte',
            'name' => 'parte',
            'error' => 'Informe ao menos 3 letras.',
        ]
    )
    ->crawler();

    $input = $field->filter('input');
    $message = $field->filter('.invalid-feedback');

    expect($message->text())
            ->toBe('Informe ao menos 3 letras.')
        ->and($message->attr('id'))
            ->toBe('parte-error')
        ->and($input->attr('aria-describedby'))
            ->toBe('parte-error')
        ->and($input->attr('aria-invalid'))
            ->toBe('true')
        ->and($input->attr('class'))
            ->toBe('form-control is-invalid');
});

/**
 * Test for a valid input: nothing about errors
 */
test('renders no error by default', function () {
    $field = $this->renderTwigComponent(
        'InputText',
        [
            'label' => 'Parte',
            'name' => 'parte',
        ]
    )
    ->crawler();

    $input = $field->filter('input');
    $message = $field->filter('.invalid-feedback');

    expect($message->count())
            ->toBe(0)
        ->and($input->attr('aria-invalid'))
            ->toBeNull()
        ->and($input->attr('aria-describedby'))
            ->toBeNull();
});
