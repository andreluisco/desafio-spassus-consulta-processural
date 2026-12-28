<?php
/**
 * Test for each variant: it defines the colour
 */
test('renders badge variant', function (string $variant) {
    $badge = $this->renderTwigComponent(
        'Badge',
        [
            'label' => 'Em andamento',
            'variant' => $variant,
        ]
    )
    ->crawler()
    ->filter('.badge');

    expect($badge->text())
            ->toBe('Em andamento')
        ->and($badge->attr('class'))
            ->toContain('badge-' . $variant);
})->with(
    ['neutral', 'info', 'warning', 'success']
);

/**
 * Test for a missing or unknown variant: falls back to neutral
 */
test('renders neutral badge', function (?string $variant) {
    $badge = $this->renderTwigComponent(
        'Badge',
        [
            'label' => 'Em andamento',
            'variant' => $variant,
        ]
    )
    ->crawler()
    ->filter('.badge');

    expect($badge->attr('class'))
        ->toContain('badge-neutral');
})->with(
    [null, 'brobous']
);
