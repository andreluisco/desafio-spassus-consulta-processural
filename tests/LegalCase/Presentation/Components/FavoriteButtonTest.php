<?php
/**
 * Test for the star: off until JavaScript reads the favorites
 */
test('renders favorite button', function () {
    $button = $this->renderTwigComponent(
        'LegalCase:FavoriteButton',
        [
            'number' => '0001234-56.2024.8.19.0001',
        ]
    )
    ->crawler()
    ->filter('button');

    expect($button->text())
            ->toBe('Favoritar processo 0001234-56.2024.8.19.0001')
        ->and($button->attr('aria-pressed'))
            ->toBe('false')
        ->and($button->attr('data-controller'))
            ->toBe('favorite')
        ->and($button->attr('data-favorite-number-value'))
            ->toBe('0001234-56.2024.8.19.0001');
});
