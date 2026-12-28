<?php
namespace App\LegalCase\Infrastructure;

use App\LegalCase\Domain\Polo;
use App\LegalCase\Domain\Processo;
use App\LegalCase\Domain\ProcessoFilters;
use App\LegalCase\Domain\ProcessoParte;
use App\LegalCase\Domain\ProcessoRepository;
use App\LegalCase\Domain\ProcessoSort;
use App\LegalCase\Domain\Situacao;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;

/**
 * Names used in the queries, and their tables:
 *
 * c      processo
 * class  classe
 * cp     processo_parte
 * party  parte
 * m      movimentacao
 * type   tipo_movimento
 *
 * Subqueries on processo_parte and parte:
 *
 * filterCp, filterParty  search by party
 * sortCp, sortParty      sort by plaintiff
 */
final readonly class DoctrineProcessoRepository
    implements ProcessoRepository
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function search(ProcessoFilters $filters): array
    {
        $query = $this->withListData(
            $this->filteredBy($filters)
        );

        match ($filters->sort) {
            ProcessoSort::LastMovement => $query
                ->orderBy('c.lastMovementAt', 'DESC'),
            ProcessoSort::Number => $query
                ->orderBy('c.number'),
            ProcessoSort::Parties => $this->sortByPlaintiff($query),
        };

        return $query
            ->addOrderBy('c.id')
            ->getQuery()
            ->getResult();
    }

    public function findByNumber(string $number): ?Processo
    {
        return $this->entityManager
            ->getRepository(Processo::class)
            ->findOneBy(['number' => $number]);
    }

    public function findByNumbers(array $numbers): array
    {
        $query = $this->filteredBy(new ProcessoFilters())
            ->where('c.number IN (:numbers)')
            ->setParameter('numbers', $numbers)
            ->orderBy('c.lastMovementAt', 'DESC');

        return $this->withListData($query)
            ->getQuery()
            ->getResult();
    }

    public function countBySituation(ProcessoFilters $filters): array
    {
        $rows = $this->filteredBy($filters)
            ->select('c.situation AS situation', 'COUNT(c.id) AS total')
            ->groupBy('c.situation')
            ->getQuery()
            ->getResult();

        $totals = [];

        foreach (Situacao::cases() as $situation) {
            $totals[$situation->value] = 0;
        }

        foreach ($rows as $row) {
            $totals[$row['situation']->value] = (int) $row['total'];
        }

        return $totals;
    }

    /**
     * Loads everything the list shows in a single query
     */
    private function withListData(QueryBuilder $query): QueryBuilder
    {
        return $query
            ->select('c', 'class', 'cp', 'party', 'm', 'type')
            ->join('c.class', 'class')
            ->leftJoin('c.parties', 'cp')
            ->leftJoin('cp.party', 'party')
            ->leftJoin('c.movements', 'm')
            ->leftJoin('m.type', 'type');
    }

    private function filteredBy(ProcessoFilters $filters): QueryBuilder
    {
        // c = processo
        $query = $this->entityManager
            ->createQueryBuilder()
            ->from(Processo::class, 'c');

        if ($filters->number !== '') {
            $query
                ->andWhere('c.number LIKE :number')
                ->setParameter('number', $this->contains(
                    $this->formatNumber($filters->number)
                ));
        }

        if ($filters->party !== '') {
            $parties = $this->entityManager
                ->createQueryBuilder()
                ->select('1')
                ->from(ProcessoParte::class, 'filterCp')
                ->join('filterCp.party', 'filterParty')
                ->where('filterCp.case = c')
                ->andWhere(
                    'LOWER(UNACCENT(filterParty.name))
                    LIKE LOWER(UNACCENT(:party))'
                );

            $query
                ->andWhere("EXISTS ({$parties->getDQL()})")
                ->setParameter(
                    'party',
                    $this->contains($filters->party)
                );
        }

        if ($filters->situation !== null) {
            $query
                ->andWhere('c.situation = :situation')
                ->setParameter('situation', $filters->situation);
        }

        return $query;
    }

    private function sortByPlaintiff(QueryBuilder $query): void
    {
        $name = $this->entityManager
            ->createQueryBuilder()
            ->select('MIN(sortParty.name)')
            ->from(ProcessoParte::class, 'sortCp')
            ->join('sortCp.party', 'sortParty')
            ->where('sortCp.case = c')
            ->andWhere('sortCp.role = :plaintiff');

        $query
            ->addSelect("({$name->getDQL()}) AS HIDDEN plaintiff")
            ->setParameter('plaintiff', Polo::Autor)
            ->orderBy('plaintiff');
    }

    /**
     * Full number typed without punctuation:
     * 00012345620248190001 => 0001234-56.2024.8.19.0001
     */
    private function formatNumber(string $number): string
    {
        return preg_replace(
            '/^(\d{7})(\d{2})(\d{4})(\d)(\d{2})(\d{4})$/',
            '$1-$2.$3.$4.$5.$6',
            $number
        );
    }

    /**
     * "%" and "_" typed by the user are plain text
     */
    private function contains(string $text): string
    {
        return '%' . addcslashes($text, '\\%_') . '%';
    }
}
