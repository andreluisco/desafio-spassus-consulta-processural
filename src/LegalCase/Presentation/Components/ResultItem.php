<?php
namespace App\LegalCase\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class ResultItem
{
    public string $number;
    public string $parties;
    public string $caseClass;
    public string $situation;
    public array $lastMovement;
}
