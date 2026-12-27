<?php
namespace App\Common\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class InputText
{
    public string $label;
    public string $name;
    public ?string $icon = null;
    public ?string $error = null;
}
