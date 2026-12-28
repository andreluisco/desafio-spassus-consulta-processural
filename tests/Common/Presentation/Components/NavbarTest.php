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
            $link->matches('.active'),
            $link->attr('aria-current'),
            $link->filter('i')->attr('class'),
        ]
    );

    expect($rendered)
        ->toBe([
            [
                'Processos',
                '/',
                true,
                'page',
                'bi bi-folder2',
            ],
            [
                'Favoritos',
                '/favoritos',
                false,
                null,
                'bi bi-star',
            ],
        ]);
});

/**
 * Test for small screens: a button opens the menu with the links
 */
test('renders navbar menu', function () {
    $navbar = $this->renderTwigComponent(
        'Navbar',
        [
            'links' => [
                [
                    'label' => 'Processos',
                    'icon' => 'folder2',
                    'href' => '/',
                ],
            ],
        ]
    )
    ->crawler()
    ->filter('.navbar');

    $button = $navbar->filter('[data-bs-toggle="offcanvas"]');
    $menu = $navbar->filter('.offcanvas-start');

    expect($button->text())
            ->toBe('Abrir menu')
        ->and($button->attr('class'))
            ->toContain('d-lg-none')
        ->and($button->attr('data-bs-target'))
            ->toBe('#' . $menu->attr('id'))
        ->and($menu->filter('.offcanvas-title .logo')->count())
            ->toBe(1)
        ->and($menu->filter('.navbar-nav a')->text())
            ->toBe('Processos');
});
