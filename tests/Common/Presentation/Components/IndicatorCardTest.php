<?php
/**
 * Test for an indicator with its number and label
 */
test('renders indicator with number and label', function () {
    $card = $this->renderTwigComponent(
        'IndicatorCard',
        [
            'label' => 'Em andamento',
            'value' => 328,
            'icon' => 'arrow-repeat',
        ]
    )
    ->crawler()
    ->filter('.indicator-card');

    $value = $card->filter('.indicator-card-value');
    $label = $card->filter('.indicator-card-label');

    expect($value->text())
            ->toBe('328')
        ->and($label->text())
            ->toBe('Em andamento');
});

/**
 * Test for big numbers with thousands separator
 */
test('renders value with thousands separator', function () {
    $value = $this->renderTwigComponent(
        'IndicatorCard',
        [
            'label' => 'Processos',
            'value' => 1248,
            'icon' => 'arrow-repeat',
        ]
    )
    ->crawler()
    ->filter('.indicator-card-value');

    expect($value->text())
        ->toBe('1.248');
});

/**
 * Test for the icon: decorative, hidden from screen readers
 */
test('renders indicator with icon', function () {
    $icon = $this->renderTwigComponent(
        'IndicatorCard',
        [
            'label' => 'Em andamento',
            'value' => 328,
            'icon' => 'arrow-repeat',
        ]
    )
    ->crawler()
    ->filter('.indicator-card-icon i');

    expect($icon->count())
            ->toBe(1)
        ->and($icon->attr('class'))
            ->toBe('bi bi-arrow-repeat')
        ->and($icon->attr('aria-hidden'))
            ->toBe('true');
});

/**
 * Test for the default variant: neutral
 */
test('renders neutral indicator by default', function () {
    $card = $this->renderTwigComponent(
        'IndicatorCard',
        [
            'label' => 'Processos',
            'value' => 1248,
            'icon' => 'folder2',
        ]
    )
    ->crawler()
    ->filter('.indicator-card');

    expect($card->attr('class'))
        ->toBe('indicator-card indicator-card-neutral');
});

/**
 * Test for each variant: it defines the icon colour
 */
test('renders indicator variant', function (string $variant) {
    $card = $this->renderTwigComponent(
        'IndicatorCard',
        [
            'label' => 'Processos',
            'value' => 1248,
            'icon' => 'folder2',
            'variant' => $variant,
        ]
    )
    ->crawler()
    ->filter('.indicator-card');

    expect($card->attr('class'))
        ->toBe('indicator-card indicator-card-' . $variant);
})->with(
    ['neutral', 'info', 'warning', 'success']
);

/**
 * Test for an unknown variant: falls back to neutral
 */
test('renders neutral when variant is unknown', function () {
    $card = $this->renderTwigComponent(
        'IndicatorCard',
        [
            'label' => 'Processos',
            'value' => 1248,
            'icon' => 'folder2',
            'variant' => 'brobous',
        ]
    )
    ->crawler()
    ->filter('.indicator-card');

    expect($card->attr('class'))
        ->toBe('indicator-card indicator-card-neutral');
});
