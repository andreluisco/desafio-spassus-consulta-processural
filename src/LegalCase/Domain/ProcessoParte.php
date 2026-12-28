<?php
namespace App\LegalCase\Domain;

use Doctrine\ORM\Mapping as ORM;

/**
 * A party in a case, with its role
 */
#[ORM\Entity]
#[ORM\Table(name: 'processo_parte')]
#[ORM\UniqueConstraint(
    name: 'processo_parte_polo_unique',
    columns: ['processo_id', 'parte_id', 'polo'],
)]
class ProcessoParte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    public function __construct(
        #[ORM\ManyToOne(inversedBy: 'parties')]
        #[ORM\JoinColumn(name: 'processo_id', nullable: false)]
        public private(set) Processo $case,

        #[ORM\ManyToOne]
        #[ORM\JoinColumn(name: 'parte_id', nullable: false)]
        public private(set) Parte $party,

        #[ORM\Column(name: 'polo', length: 20)]
        public private(set) Polo $role,
    ) {
    }
}
