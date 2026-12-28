<?php
/**
 * Test for a data item with icon, label and value
 */
test('renders data item', function () {
    $item = $this->renderTwigComponent(
        'DataItem',
        [
            'icon' => 'people',
            'label' => 'Partes',
        ],
        'João da Silva'
    )
    ->crawler();

    $icon = $item->filter('dt i');

    expect($item->filter('dt')->text())
            ->toBe('Partes')
        ->and($item->filter('dd')->text())
            ->toBe('João da Silva')
        ->and($icon->attr('class'))
            ->toContain('bi-people')
        ->and($icon->attr('aria-hidden'))
            ->toBe('true');
});
