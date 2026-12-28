<?php
namespace App\LegalCase\Domain;

use Doctrine\ORM\Mapping as ORM;

/**
 * Subject of a case: "Responsabilidade Civil"
 */
#[ORM\Entity]
#[ORM\Table(name: 'assunto')]
class Subject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'cod_assunto')]
    public private(set) int $code;

    public function __construct(
        #[ORM\Column(name: 'descricao', length: 200)]
        public private(set) string $description,
    ) {
    }
}
