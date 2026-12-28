<?php
/**
 * Test for a navbar with the logo linked to the home page
 */
test('renders navbar with logo', function () {
    $navbar = $this->renderTwigComponent('Navbar')
                   ->crawler()
                   ->filter('nav.navbar');

    $brand = $navbar->filter('a.navbar-brand');

    expect($navbar->attr('aria-label'))
            ->toBe('Principal')
        ->and($brand->attr('href'))
            ->toBe('/')
        ->and($brand->filter('.logo')->text())
            ->toBe('Portal Jurídico');
});

/**
 * Test for the links: same order, only the current page is marked
 */
test('renders navbar links', function () {
    $links = $this->renderTwigComponent(
        'Navbar',
        [
            'links' => [
                [
                    'label' => 'Processos',
                    'icon' => 'folder2',
                    'href' => '/',
                    'active' => true,
                ],
                [
                    'label' => 'Favoritos',
                    'icon' => 'star',
                    'href' => '/favoritos',
                ],
            ],
        ]
    )
    ->crawler()
    ->filter('.navbar-nav a');

    $rendered = $links->each(
        fn ($link) => [
            $link->text(),
            $link->attr('href'),
            $link->attr('class'),
            $link->attr('aria-current'),
            $link->filter('i')->attr('class'),
        ]
    );

    expect($rendered)
        ->toBe([
            [
                'Processos',
                '/',
                'nav-link active',
                'page',
                'bi bi-folder2',
            ],
            [
                'Favoritos',
                '/favoritos',
                'nav-link',
                null,
                'bi bi-star',
            ],
        ]);
});
