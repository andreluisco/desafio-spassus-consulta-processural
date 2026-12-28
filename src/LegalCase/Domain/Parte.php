<?php
namespace App\LegalCase\Domain;

use Doctrine\ORM\Mapping as ORM;

/**
 * Person or company, in one or more cases
 */
#[ORM\Entity]
#[ORM\Table(name: 'parte')]
class Parte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    public function __construct(
        #[ORM\Column(name: 'nome', length: 200)]
        public private(set) string $name,

        #[ORM\Column(name: 'tipo', length: 2)]
        public private(set) TipoParte $type,

        #[ORM\Column(name: 'cpf_cnpj', length: 20, unique: true)]
        public private(set) string $document,

        #[ORM\Column(name: 'advogado')]
        public private(set) bool $lawyer = false,
    ) {
    }
}
