<?php
namespace App\LegalCase\Presentation\Components;

use App\LegalCase\Domain\Processo;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class ResultList
{
    public int $total;

    /** @var Processo[] */
    public array $cases;

    public string $sort = 'movimentacao';
}
