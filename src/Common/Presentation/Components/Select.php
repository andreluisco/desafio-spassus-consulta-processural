<?php
namespace App\Common\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class Select
{
    public string $label;
    public string $name;
    public array $options = [];
    public ?string $value = null;
    public bool $hideLabel = false;
    public ?string $error = null;
}
