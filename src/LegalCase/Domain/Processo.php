<?php
namespace App\LegalCase\Domain;

use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'processo')]
#[ORM\Index(
    name: 'processo_situacao_index',
    columns: ['situacao'],
)]
#[ORM\Index(
    name: 'processo_ultima_mov_index',
    columns: ['data_ultima_mov'],
)]
class Processo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    /**
     * Set by the database trigger, never by PHP
     */
    #[ORM\Column(
        name: 'data_ultima_mov',
        nullable: true,
        insertable: false,
        updatable: false,
    )]
    public private(set) ?DateTimeImmutable $lastMovementAt = null;

    /** @var Collection<int, ProcessoParte> */
    #[ORM\OneToMany(
        targetEntity: ProcessoParte::class,
        mappedBy: 'case',
        cascade: ['persist'],
    )]
    #[ORM\OrderBy(['id' => 'ASC'])]
    public private(set) Collection $parties;

    /** @var Collection<int, Movimentacao> newest first */
    #[ORM\OneToMany(
        targetEntity: Movimentacao::class,
        mappedBy: 'case',
        cascade: ['persist'],
    )]
    #[ORM\OrderBy(['date' => 'DESC'])]
    public private(set) Collection $movements;

    public function __construct(
        #[ORM\Column(name: 'numero_processo', length: 30, unique: true)]
        public private(set) string $number,

        #[ORM\ManyToOne]
        #[ORM\JoinColumn(
            name: 'cod_classe',
            referencedColumnName: 'cod_classe',
            nullable: false,
        )]
        public private(set) Classe $class,

        #[ORM\ManyToOne]
        #[ORM\JoinColumn(
            name: 'cod_assunto',
            referencedColumnName: 'cod_assunto',
            nullable: false,
        )]
        public private(set) Assunto $subject,

        #[ORM\Column(name: 'situacao', length: 20)]
        public private(set) Situacao $situation,

        #[ORM\Column(name: 'data_distribuicao', type: Types::DATE_IMMUTABLE)]
        public private(set) DateTimeImmutable $distributedAt,
    ) {
        $this->parties = new ArrayCollection();
        $this->movements = new ArrayCollection();
    }

    public function addParty(Parte $party, Polo $role): void
    {
        $this->parties->add(
            new ProcessoParte($this, $party, $role)
        );
    }

    public function addMovement(
        TipoMovimento $type,
        DateTimeImmutable $date,
        string $description
    ): void {
        $this->movements->add(
            new Movimentacao($this, $type, $date, $description)
        );
    }

    /**
     * "João da Silva × Município de Vila Nova"
     */
    public function partiesLabel(): string
    {
        return implode(' × ', array_filter([
            $this->namesOf(Polo::Autor),
            $this->namesOf(Polo::Reu),
        ]));
    }

    private function namesOf(Polo $role): string
    {
        $names = $this->parties
            ->filter(fn (ProcessoParte $item) => $item->role === $role)
            ->map(fn (ProcessoParte $item) => $item->party->name)
            ->toArray();

        return implode(', ', $names);
    }
}
