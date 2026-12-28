<?php
use App\LegalCase\Domain\Assunto;
use App\LegalCase\Domain\Classe;
use App\LegalCase\Domain\Processo;
use App\LegalCase\Domain\Situacao;
use App\LegalCase\Domain\TipoMovimento;
use Doctrine\ORM\EntityManagerInterface;

beforeEach(function () {
    $this->entityManager = static::getContainer()
                                 ->get(EntityManagerInterface::class);

    $this->entityManager->beginTransaction();
});

/**
 * Nothing stays in the test database
 */
afterEach(function () {
    $this->entityManager->rollback();
});

/**
 * Test for the trigger: the case always has the date
 * of its newest movement
 */
test('keeps the last movement date', function () {
    $class = new Classe('Ação Civil Pública');
    $subject = new Assunto('Responsabilidade Civil');
    $type = new TipoMovimento('Despacho');

    $case = new Processo(
        '9999999-99.2024.8.19.0001',
        $class,
        $subject,
        Situacao::EmAndamento,
        new DateTimeImmutable('2024-01-10'),
    );

    $case->addMovement(
        $type,
        new DateTimeImmutable('2026-11-17 14:32'),
        'Newest movement'
    );

    $case->addMovement(
        $type,
        new DateTimeImmutable('2026-11-14 09:15'),
        'Older movement'
    );

    foreach ([$class, $subject, $type, $case] as $entity) {
        $this->entityManager->persist($entity);
    }

    $this->entityManager->flush();

    $database = $this->entityManager->getConnection();

    $lastDate = fn () => $database->fetchOne(
        'SELECT data_ultima_mov FROM processo WHERE id = ?',
        [$case->id]
    );

    $added = $lastDate();

    $database->executeStatement(
        "UPDATE movimentacao
         SET data_movimentacao = '2026-11-20 10:00'
         WHERE descricao = 'Newest movement'"
    );

    $changed = $lastDate();

    $database->executeStatement(
        "DELETE FROM movimentacao
         WHERE descricao = 'Newest movement'"
    );

    $deleted = $lastDate();

    expect($added)
        ->toBe('2026-11-17 14:32:00')
        ->and($changed)
        ->toBe('2026-11-20 10:00:00')
        ->and($deleted)
        ->toBe('2026-11-14 09:15:00');
});
