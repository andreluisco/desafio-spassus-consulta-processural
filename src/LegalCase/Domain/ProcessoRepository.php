<?php
namespace App\LegalCase\Domain;

interface ProcessoRepository
{
    /**
     * @return Processo[]
     */
    public function search(ProcessoFilters $filters): array;

    public function findByNumber(string $number): ?Processo;

    /**
     * Last movement first. Unknown numbers are ignored
     *
     * @param string[] $numbers
     *
     * @return Processo[]
     */
    public function findByNumbers(array $numbers): array;

    /**
     * Totals of the same search, zeros included:
     * ['andamento' => 5, 'aguardando' => 4, 'baixado' => 0]
     *
     * @return array<string, int>
     */
    public function countBySituation(ProcessoFilters $filters): array;
}
