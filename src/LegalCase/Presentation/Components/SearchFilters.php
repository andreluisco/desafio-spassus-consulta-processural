<?php
namespace App\LegalCase\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class SearchFilters
{
    public string $number = '';
    public string $party = '';
    public string $situation = '';
}
