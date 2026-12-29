<?php

namespace App\LegalCase\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class FavoriteButton
{
    public string $number;
}
