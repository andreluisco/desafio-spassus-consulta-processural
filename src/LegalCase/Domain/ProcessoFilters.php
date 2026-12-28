<?php
namespace App\LegalCase\Domain;

/**
 * What the user is searching for. Empty means "all"
 */
final readonly class ProcessoFilters
{
    public function __construct(
        public string $number = '',
        public string $party = '',
        public ?Situacao $situation = null,
        public ProcessoSort $sort = ProcessoSort::LastMovement,
    ) {
    }
}
