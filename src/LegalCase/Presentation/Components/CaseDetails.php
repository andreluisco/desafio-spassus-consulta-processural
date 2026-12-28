<?php
namespace App\LegalCase\Presentation\Components;

use DateTimeInterface;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class CaseDetails
{
    public string $number;
    public string $caseClass;
    public string $parties;
    public string $situation;
    public DateTimeInterface $distributedAt;
    public array $movements;
}
