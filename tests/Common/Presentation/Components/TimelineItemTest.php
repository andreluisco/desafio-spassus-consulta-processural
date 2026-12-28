<?php
/**
 * Test for a timeline item with title, date and description
 */
test('renders timeline item', function () {
    $item = $this->renderTwigComponent(
        'TimelineItem',
        [
            'title' => 'Despacho',
            'date' => new DateTimeImmutable('2026-11-17 14:32'),
            'description' => 'Proferido despacho.',
        ]
    )
    ->crawler()
    ->filter('li.timeline-item');

    $title = $item->filter('.timeline-item-title');
    $date = $item->filter('time');
    $description = $item->filter('.timeline-item-description');

    expect($title->text())
            ->toBe('Despacho')
        ->and($date->text())
            ->toBe('17/11/2026 14:32')
        ->and($date->attr('datetime'))
            ->toBe('2026-11-17 14:32')
        ->and($description->text())
            ->toBe('Proferido despacho.');
});

/**
 * Test for the current timeline item
 */
test('renders current timeline item', function () {
    $item = $this->renderTwigComponent(
        'TimelineItem',
        [
            'title' => 'Despacho',
            'date' => new DateTimeImmutable('2026-11-17 14:32'),
            'description' => 'Proferido despacho.',
            'current' => true,
        ]
    )
    ->crawler()
    ->filter('li');

    expect($item->attr('class'))
        ->toContain('timeline-item-current');
});

/**
 * Test for a timeline item that is not the current one
 */
test('is not current by default', function () {
    $item = $this->renderTwigComponent(
        'TimelineItem',
        [
            'title' => 'Conclusão ao juiz',
            'date' => new DateTimeImmutable('2026-11-14 09:15'),
            'description' => 'Conclusos para decisão.',
        ]
    )
    ->crawler()
    ->filter('li');

    expect($item->attr('class'))
        ->not->toContain('timeline-item-current');
});
