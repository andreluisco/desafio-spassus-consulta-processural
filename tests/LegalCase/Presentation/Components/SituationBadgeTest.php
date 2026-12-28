<?php
/**
 * Test for each situation: its text and its colour
 */
test('renders situation badge', function (
    string $situation,
    string $label,
    string $variant
) {
    $badge = $this->renderTwigComponent(
        'LegalCase:SituationBadge',
        [
            'situation' => $situation,
        ]
    )
    ->crawler()
    ->filter('.badge');

    expect($badge->text())
        ->toBe($label)
        ->and($badge->attr('class'))
        ->toContain('badge-' . $variant);
})->with([
    ['andamento', 'Em andamento', 'info'],
    ['aguardando', 'Aguardando ato', 'warning'],
    ['baixado', 'Baixado', 'success'],
]);
