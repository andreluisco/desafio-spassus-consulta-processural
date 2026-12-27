<?php

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\UX\TwigComponent\Test\InteractsWithTwigComponents;

pest()
    ->extend(WebTestCase::class)
    ->use(InteractsWithTwigComponents::class)
    ->in('Common', 'LegalCase');
