<?php
/**
 * Test for a message with its title and text
 */
test('renders message with title and text', function () {
    $message = $this->renderTwigComponent(
        'StateMessage',
        [
            'title' => 'Nenhum processo encontrado',
            'text' => 'Revise os filtros e tente novamente.',
        ]
    )
    ->crawler()
    ->filter('.state-message');

    $title = $message->filter('.state-message-title');
    $text = $message->filter('.state-message-text');

    expect($title->text())
            ->toBe('Nenhum processo encontrado')
        ->and($text->text())
            ->toBe('Revise os filtros e tente novamente.');
});

/**
 * Test for the icon: decorative, hidden from screen readers
 */
test('renders message with icon', function () {
    $icon = $this->renderTwigComponent(
        'StateMessage',
        [
            'title' => 'Nenhum processo encontrado',
            'text' => 'Revise os filtros e tente novamente.',
            'icon' => 'inbox',
        ]
    )
                 ->crawler()
                 ->filter('.state-message-icon i');

    expect($icon->count())
            ->toBe(1)
        ->and($icon->attr('class'))
            ->toBe('bi bi-inbox')
        ->and($icon->attr('aria-hidden'))
            ->toBe('true');
});

/**
 * Test for a message without icon: no empty circle
 */
test('renders message without icon by default', function () {
    $icon = $this->renderTwigComponent(
        'StateMessage',
        [
            'title' => 'Nenhum processo encontrado',
            'text' => 'Revise os filtros e tente novamente.',
        ]
    )
    ->crawler()
    ->filter('.state-message-icon');

    expect($icon->count())
        ->toBe(0);
});

/**
 * Test for each variant: it defines the colours
 */
test('renders message variant', function (string $variant) {
    $message = $this->renderTwigComponent(
        'StateMessage',
        [
            'title' => 'Nenhum processo encontrado',
            'text' => 'Revise os filtros e tente novamente.',
            'variant' => $variant,
        ]
    )
    ->crawler()
    ->filter('.state-message');

    expect($message->attr('class'))
        ->toContain('state-message-' . $variant);
})->with(
    ['neutral', 'warning', 'danger']
);

/**
 * Test for a missing or unknown variant: falls back to neutral
 */
test('renders neutral message', function (?string $variant) {
    $message = $this->renderTwigComponent(
        'StateMessage',
        [
            'title' => 'Nenhum processo encontrado',
            'text' => 'Revise os filtros e tente novamente.',
            'variant' => $variant,
        ]
    )
    ->crawler()
    ->filter('.state-message');

    expect($message->attr('class'))
        ->toContain('state-message-neutral');
})->with(
    [null, 'brobous']
);

/**
 * Test for the content: placed after the text
 */
test('renders content after the text', function () {
    $message = $this->renderTwigComponent(
        'StateMessage',
        [
            'title' => 'Nenhum processo encontrado',
            'text' => 'Revise os filtros e tente novamente.',
        ],
        '<button>Limpar filtros</button>'
    )
    ->crawler()
    ->filter('.state-message');

    $button = $message->filter('.state-message-text + button');

    expect($button->count())
            ->toBe(1)
        ->and($button->text())
            ->toBe('Limpar filtros');
});

/**
 * Test for the loading state: spinner in place of the icon,
 * and screen readers announce the message
 */
test('renders loading message', function () {
    $message = $this->renderTwigComponent(
        'StateMessage',
        [
            'title' => 'Buscando processos...',
            'text' => 'Os resultados aparecem aqui em instantes.',
            'icon' => 'inbox',
            'loading' => true,
        ]
    )
    ->crawler()
    ->filter('.state-message');

    $spinner = $message->filter('.spinner-border');
    $icon = $message->filter('.state-message-icon');

    expect($message->attr('role'))
            ->toBe('status')
        ->and($spinner->count())
            ->toBe(1)
        ->and($spinner->attr('aria-hidden'))
            ->toBe('true')
        ->and($icon->count())
            ->toBe(0);
});

/**
 * Test for a message that is not loading: no spinner
 */
test('renders message without spinner by default', function () {
    $message = $this->renderTwigComponent(
        'StateMessage',
        [
            'title' => 'Nenhum processo encontrado',
            'text' => 'Revise os filtros e tente novamente.',
        ]
    )
    ->crawler()
    ->filter('.state-message');

    $spinner = $message->filter('.spinner-border');

    expect($message->attr('role'))
            ->toBeNull()
        ->and($spinner->count())
            ->toBe(0);
});

/**
 * Test for the button: placed after the text, with its action
 */
test('renders message with button', function () {
    $message = $this->renderTwigComponent(
        'StateMessage',
        [
            'title' => 'Nenhum processo encontrado',
            'text' => 'Revise os filtros e tente novamente.',
            'button' => [
                'label' => 'Limpar filtros',
                'variant' => 'secondary',
                'data-action' => 'search#clear',
            ],
        ]
    )
    ->crawler()
    ->filter('.state-message');

    $button = $message->filter('.state-message-text + button');

    expect($button->count())
            ->toBe(1)
        ->and($button->text())
            ->toBe('Limpar filtros')
        ->and($button->attr('class'))
            ->toBe('btn btn-secondary')
        ->and($button->attr('data-action'))
            ->toBe('search#clear');
});

/**
 * Test for a message without button
 */
test('renders message without button by default', function () {
    $button = $this->renderTwigComponent(
        'StateMessage',
        [
            'title' => 'Buscando processos...',
            'text' => 'Os resultados aparecem aqui em instantes.',
        ]
    )
    ->crawler()
    ->filter('button');

    expect($button->count())
        ->toBe(0);
});
