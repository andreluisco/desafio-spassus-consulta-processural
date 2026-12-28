<?php
namespace App\LegalCase\Domain;

use Doctrine\ORM\Mapping as ORM;

/**
 * Class of a case: "Ação Civil Pública"
 */
#[ORM\Entity]
#[ORM\Table(name: 'classe')]
class CaseClass
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'cod_classe')]
    public private(set) int $code;

    public function __construct(
        #[ORM\Column(name: 'descricao', length: 100)]
        public private(set) string $description,
    ) {
    }
}
