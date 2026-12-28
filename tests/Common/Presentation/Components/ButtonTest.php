<?php

/**
 * Test for a primary button with label only
 */
test('renders label primary button', function () {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Buscar'
        ]
    )
    ->crawler()
    ->filter('button');

    expect($button->text())
            ->toBe('Buscar')
        ->and($button->attr('type'))
            ->toBe('button')
        ->and($button->attr('class'))
            ->toBe('btn btn-primary');
});

/**
 * Test for a primary button with icon and label
 */
test('renders label+icon primary button', function () {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Buscar',
            'icon' => 'search',
        ]
    )
    ->crawler()
    ->filter('button');

    $icon = $button->children()->first();

    expect($button->text())
            ->toBe('Buscar')
        ->and($button->attr('class'))
            ->toBe('btn btn-primary')
        ->and($icon->attr('class'))
            ->toBe('bi bi-search')
        ->and($icon->attr('aria-hidden'))
            ->toBe('true');
});

/**
 * Test for an outlined button with label only
 */
test('renders label outlined button', function () {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Detalhes',
            'variant' => 'secondary',
        ]
    )
    ->crawler()
    ->filter('button');

    expect($button->text())
            ->toBe('Detalhes')
        ->and($button->attr('type'))
            ->toBe('button')
        ->and($button->attr('class'))
            ->toBe('btn btn-secondary');
});

/**
 * Test for a variant that does not exist
 */
test('renders primary button when the variant is unknown', function () {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Buscar',
            'variant' => 'brobous',
        ]
    )
    ->crawler()
    ->filter('button');

    expect($button->attr('class'))
        ->toBe('btn btn-primary');
});

/**
 * Test for every variant that exists
 */
test('renders each known variant', function (string $variant) {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Buscar',
            'variant' => $variant,
        ]
    )
    ->crawler()
    ->filter('button');

    expect($button->attr('class'))
            ->toBe('btn btn-' . $variant)
        ->and($button->attr('variant'))
            ->toBeNull();
})->with(
    ['primary', 'secondary', 'link']
);

/**
 * Test for an outlined button with icon and label
 */
test('renders label+icon outlined button', function () {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Detalhes',
            'icon' => 'eye',
            'variant' => 'secondary',
        ]
    )
    ->crawler()
    ->filter('button');

    $icon = $button->children()->first();

    expect($button->text())
            ->toBe('Detalhes')
        ->and($button->attr('class'))
            ->toBe('btn btn-secondary')
        ->and($icon->attr('class'))
            ->toBe('bi bi-eye')
        ->and($icon->attr('aria-hidden'))
            ->toBe('true');
});

/**
 * Test for a primary button with icon only
 */
test('renders icon primary button', function () {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Buscar',
            'icon' => 'search',
            'variant' => 'primary',
            'iconOnly' => true,
        ]
    )
    ->crawler()
    ->filter('button');

    $icon = $button->children()->first();
    $label = $button->children()->last();

    expect($button->attr('class'))
            ->toBe('btn btn-primary btn-icon')
        ->and($icon->attr('class'))
            ->toBe('bi bi-search')
        ->and($icon->attr('aria-hidden'))
            ->toBe('true')
        ->and($label->text())
            ->toBe('Buscar')
        ->and($label->attr('class'))
            ->toBe('visually-hidden');
});

/**
 * Test for an outlined button with icon only
 */
test('renders icon outlined button', function () {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Ordenar',
            'icon' => 'arrow-down-up',
            'variant' => 'secondary',
            'iconOnly' => true,
        ]
    )
    ->crawler()
    ->filter('button');

    $icon = $button->children()->first();
    $label = $button->children()->last();

    expect($button->attr('class'))
            ->toBe('btn btn-secondary btn-icon')
        ->and($icon->attr('class'))
            ->toBe('bi bi-arrow-down-up')
        ->and($icon->attr('aria-hidden'))
            ->toBe('true')
        ->and($label->text())
            ->toBe('Ordenar')
        ->and($label->attr('class'))
            ->toBe('visually-hidden');
});

/**
 * Test for an icon only button without the icon
 */
test('throws an error when it is icon only and has no icon', function () {
    $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Buscar',
            'iconOnly' => true,
        ]
    );
})->throws('Button "Buscar" is icon only, but has no icon.');

/**
 * Test for a link button with label only
 */
test('renders label link button', function () {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Limpar filtros',
            'variant' => 'link',
        ]
    )
    ->crawler()
    ->filter('button');

    expect($button->text())
            ->toBe('Limpar filtros')
        ->and($button->attr('type'))
            ->toBe('button')
        ->and($button->attr('class'))
            ->toBe('btn btn-link');
});

/**
 * Test for an icon only button without a variant: link is its default
 */
test('renders icon link button by default', function () {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Fechar',
            'icon' => 'x-lg',
            'iconOnly' => true,
        ]
    )
    ->crawler()
    ->filter('button');

    $icon = $button->children()->first();
    $label = $button->children()->last();

    expect($button->attr('class'))
            ->toBe('btn btn-link btn-icon')
        ->and($icon->attr('class'))
            ->toBe('bi bi-x-lg')
        ->and($icon->attr('aria-hidden'))
            ->toBe('true')
        ->and($label->text())
            ->toBe('Fechar')
        ->and($label->attr('class'))
            ->toBe('visually-hidden');
});

/**
 * Test for the disabled state in every variant
 */
test('renders disabled button', function (string $variant) {
    $button = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Buscar',
            'variant' => $variant,
            'disabled' => true,
        ]
    )
    ->crawler()
    ->filter('button');

    expect($button->matches(':disabled'))
            ->toBeTrue()
        ->and($button->attr('class'))
            ->toBe('btn btn-' . $variant);
})->with(
    ['primary', 'secondary', 'link']
);

/**
 * Test for a button with an address: it's a link
 */
test('renders link when it has an address', function () {
    $link = $this->renderTwigComponent(
        'Button',
        [
            'label' => 'Ir para a consulta',
            'href' => '/',
        ]
    )
    ->crawler()
    ->filter('a.btn.btn-primary');

    expect($link->text())
            ->toBe('Ir para a consulta')
        ->and($link->attr('href'))
            ->toBe('/')
        ->and($link->attr('type'))
            ->toBeNull();
});
