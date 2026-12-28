<?php
namespace App\Common\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class DataItem
{
    public string $icon;
    public string $label;
}
