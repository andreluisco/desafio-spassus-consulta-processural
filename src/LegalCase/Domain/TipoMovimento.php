<?php
namespace App\LegalCase\Domain;

use Doctrine\ORM\Mapping as ORM;

/**
 * Type of a movement: "Despacho"
 */
#[ORM\Entity]
#[ORM\Table(name: 'tipo_movimento')]
class TipoMovimento
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'cod_tipo_mov')]
    public private(set) int $code;

    public function __construct(
        #[ORM\Column(name: 'descricao', length: 200)]
        public private(set) string $description,
    ) {
    }
}
