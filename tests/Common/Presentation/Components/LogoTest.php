<?php
/**
 * Test for the logo: only the name is read by screen readers
 */
test('renders logo with the portal name', function () {
    $logo = $this->renderTwigComponent('Logo')
                 ->crawler()
                 ->filter('.logo');

    $drawing = $logo->filter('svg');

    expect($logo->text())
            ->toBe('Portal Jurídico')
        ->and($drawing->attr('aria-hidden'))
            ->toBe('true');
});

