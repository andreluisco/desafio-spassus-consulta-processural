<?php
/**
 * Test for a drawer named by its title
 */
test('renders drawer with its title', function () {
    $drawer = $this->renderTwigComponent(
        'Drawer',
        [
            'id' => 'case-details',
            'title' => 'Detalhes do processo',
        ]
    )
    ->crawler()
    ->filter('.offcanvas');

    $title = $drawer->filter('.offcanvas-header h2');

    expect($title->text())
            ->toBe('Detalhes do processo')
        ->and($drawer->attr('id'))
            ->toBe('case-details')
        ->and($drawer->attr('tabindex'))
            ->toBe('-1')
        ->and($drawer->attr('aria-labelledby'))
            ->toBe($title->attr('id'));
});

/**
 * Test for the close button: Bootstrap closes the drawer
 */
test('renders drawer with close button', function () {
    $button = $this->renderTwigComponent(
        'Drawer',
        [
            'id' => 'case-details',
            'title' => 'Detalhes do processo',
        ]
    )
    ->crawler()
    ->filter('.offcanvas-header button');

    $icon = $button->filter('i');

    expect($button->text())
            ->toBe('Fechar')
        ->and($button->attr('data-bs-dismiss'))
            ->toBe('offcanvas')
        ->and($icon->attr('class'))
            ->toBe('bi bi-x-lg');
});

/**
 * Test for the content: placed in the body of the drawer
 */
test('renders drawer content', function () {
    $body = $this->renderTwigComponent(
        'Drawer',
        [
            'id' => 'case-details',
            'title' => 'Detalhes do processo',
        ],
        '<p>Ação Civil Pública</p>'
    )
    ->crawler()
    ->filter('.offcanvas > .offcanvas-body');

    $content = $body->filter('p');

    expect($content->text())
        ->toBe('Ação Civil Pública');
});

/**
 * Test for each placement: the side where the drawer opens
 */
test('renders drawer placement', function (string $placement) {
    $drawer = $this->renderTwigComponent(
        'Drawer',
        [
            'id' => 'menu',
            'title' => 'Menu',
            'placement' => $placement,
        ]
    )
    ->crawler()
    ->filter('.offcanvas');

    expect($drawer->attr('class'))
        ->toContain('offcanvas-' . $placement);
})->with(
    ['start', 'end']
);

/**
 * Test for a missing or unknown placement: opens from the right
 */
test('renders drawer on the right', function (?string $placement) {
    $drawer = $this->renderTwigComponent(
        'Drawer',
        [
            'id' => 'case-details',
            'title' => 'Detalhes do processo',
            'placement' => $placement,
        ]
    )
    ->crawler()
    ->filter('.offcanvas');

    expect($drawer->attr('class'))
        ->toContain('offcanvas-end');
})->with(
    [null, 'brobous']
);

/**
 * Test for a custom title: replaces the text
 */
test('renders drawer with custom title', function () {
    $title = $this->renderTwigComponent(
        'Drawer',
        [
            'id' => 'menu',
            'title' => 'Menu',
        ],
        blocks: ['title' => '<strong>Portal Jurídico</strong>']
    )
    ->crawler()
    ->filter('.offcanvas-title');

    expect($title->filter('strong')->count())
            ->toBe(1)
        ->and($title->text())
            ->toBe('Portal Jurídico');
});
