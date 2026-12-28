<?php

use App\LegalCase\Domain\Assunto;
use App\LegalCase\Domain\Classe;
use App\LegalCase\Domain\Parte;
use App\LegalCase\Domain\Polo;
use App\LegalCase\Domain\Processo;
use App\LegalCase\Domain\ProcessoFilters;
use App\LegalCase\Domain\ProcessoSort;
use App\LegalCase\Domain\Situacao;
use App\LegalCase\Domain\TipoMovimento;
use App\LegalCase\Domain\TipoParte;
use App\LegalCase\Infrastructure\DoctrineProcessoRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Three cases:
 * 1: João × Vila Nova, andamento, moved in January
 * 2: Maria × Vila Nova, aguardando, moved in March
 * 3: Ana × João, baixado, moved in February
 */
beforeEach(function () {
    $this->entityManager = static::getContainer()
        ->get(EntityManagerInterface::class);

    $this->entityManager->beginTransaction();

    $class = new Classe('Procedimento Comum');
    $subject = new Assunto('Rescisão de Contrato');
    $type = new TipoMovimento('Despacho');

    $joao = new Parte('João Silva', TipoParte::PessoaFisica, '1');
    $maria = new Parte('Maria Souza', TipoParte::PessoaFisica, '2');
    $ana = new Parte('Ana Lima', TipoParte::PessoaFisica, '3');
    $city = new Parte('Vila Nova', TipoParte::PessoaJuridica, '4');

    $cases = [
        [
            '0000001-11.2024.8.19.0001',
            Situacao::EmAndamento,
            $joao,
            $city,
            '2026-01-10',
        ],
        [
            '0000002-22.2024.8.19.0002',
            Situacao::AguardandoAto,
            $maria,
            $city,
            '2026-03-10',
        ],
        [
            '0000003-33.2024.8.19.0003',
            Situacao::Baixado,
            $ana,
            $joao,
            '2026-02-10',
        ],
    ];

    $entities = [$class, $subject, $type, $joao, $maria, $ana, $city];

    foreach ($cases as $data) {
        [$number, $situation, $plaintiff, $defendant, $date] = $data;

        $case = new Processo(
            $number,
            $class,
            $subject,
            $situation,
            new DateTimeImmutable('2024-01-10'),
        );

        $case->addParty($plaintiff, Polo::Autor);
        $case->addParty($defendant, Polo::Reu);

        $case->addMovement(
            $type,
            new DateTimeImmutable('2025-01-10'),
            'Old'
        );

        $case->addMovement(
            $type,
            new DateTimeImmutable($date),
            'New'
        );

        $entities[] = $case;
    }

    foreach ($entities as $entity) {
        $this->entityManager->persist($entity);
    }

    $this->entityManager->flush();
    $this->entityManager->clear();

    $this->repository = new DoctrineProcessoRepository(
        $this->entityManager
    );
});

/**
 * Nothing stays in the test database
 */
afterEach(function () {
    $this->entityManager->rollback();
});

/**
 * Test for the filters, alone and combined, and the sort.
 * The expected cases are in the order they must appear
 */
test('searches cases', function (
    ProcessoFilters $filters,
    array $expected
) {
    $found = array_map(
        fn (Processo $case) => (int) substr($case->number, 0, 7),
        $this->repository->search($filters)
    );

    expect($found)
        ->toBe($expected);
})->with([
    'all, last movement first' => [
        new ProcessoFilters(),
        [2, 3, 1],
    ],
    'part of the number' => [
        new ProcessoFilters(number: '0000002-22'),
        [2],
    ],
    'number without punctuation' => [
        new ProcessoFilters(number: '00000022220248190002'),
        [2],
    ],
    'party, on both sides' => [
        new ProcessoFilters(party: 'JOÃO'),
        [3, 1],
    ],
    'party without accent' => [
        new ProcessoFilters(party: 'joao'),
        [3, 1],
    ],
    'situation' => [
        new ProcessoFilters(situation: Situacao::AguardandoAto),
        [2],
    ],
    'number, party and situation' => [
        new ProcessoFilters(
            number: '2024',
            party: 'joão',
            situation: Situacao::Baixado,
        ),
        [3],
    ],
    'no results' => [
        new ProcessoFilters(
            party: 'maria',
            situation: Situacao::Baixado,
        ),
        [],
    ],
    'percent sign is plain text' => [
        new ProcessoFilters(party: '%'),
        [],
    ],
    'sorted by number' => [
        new ProcessoFilters(sort: ProcessoSort::Number),
        [1, 2, 3],
    ],
    'sorted by parties' => [
        new ProcessoFilters(sort: ProcessoSort::Parties),
        [3, 1, 2],
    ],
]);

/**
 * Test for the case data: complete even when the search
 * matches only one party, with the newest movement first
 */
test('loads parties and movements', function () {
    [$case] = $this->repository->search(
        new ProcessoFilters(party: 'ana')
    );

    expect($case->partiesLabel())
            ->toBe('Ana Lima × João Silva')
        ->and($case->movements->first()->description)
            ->toBe('New')
        ->and($case->movements)
            ->toHaveCount(2);
});

/**
 * Test for the indicators: same filters as the search
 */
test('counts cases by situation', function () {
    $totals = $this->repository->countBySituation(
        new ProcessoFilters(party: 'joão')
    );

    expect($totals)
        ->toBe([
            'andamento' => 1,
            'aguardando' => 0,
            'baixado' => 1,
        ]);
});
