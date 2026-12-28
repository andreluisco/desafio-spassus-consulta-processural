<?php
namespace App\LegalCase\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class ResultList
{
    public int $total;
    public array $cases;
    public string $sort = 'movimentacao';
}
