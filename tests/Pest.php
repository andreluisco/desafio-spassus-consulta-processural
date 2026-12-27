<?php

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

pest()->extend(WebTestCase::class)->in('common', 'LegalCase');
