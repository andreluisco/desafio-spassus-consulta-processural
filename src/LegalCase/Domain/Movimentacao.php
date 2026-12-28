<?php
namespace App\LegalCase\Domain;

use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'movimentacao')]
#[ORM\Index(
    name: 'movimentacao_processo_data_index',
    columns: ['processo_id', 'data_movimentacao'],
)]
class Movimentacao
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    public function __construct(
        #[ORM\ManyToOne(inversedBy: 'movements')]
        #[ORM\JoinColumn(name: 'processo_id', nullable: false)]
        public private(set) Processo $case,

        #[ORM\ManyToOne]
        #[ORM\JoinColumn(
            name: 'cod_tipo_mov',
            referencedColumnName: 'cod_tipo_mov',
            nullable: false,
        )]
        public private(set) TipoMovimento $type,

        #[ORM\Column(name: 'data_movimentacao')]
        public private(set) DateTimeImmutable $date,

        #[ORM\Column(name: 'descricao', type: Types::TEXT)]
        public private(set) string $description,
    ) {
    }
}
