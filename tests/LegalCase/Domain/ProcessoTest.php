<?php
use App\LegalCase\Domain\Assunto;
use App\LegalCase\Domain\Classe;
use App\LegalCase\Domain\Parte;
use App\LegalCase\Domain\Polo;
use App\LegalCase\Domain\Processo;
use App\LegalCase\Domain\Situacao;
use App\LegalCase\Domain\TipoParte;

/**
 * Test for the parties text: plaintiffs × defendants
 */
test('shows plaintiffs and defendants', function () {
    $case = new Processo(
        '0001234-56.2024.8.19.0001',
        new Classe('Ação Civil Pública'),
        new Assunto('Responsabilidade Civil'),
        Situacao::EmAndamento,
        new DateTimeImmutable('2024-01-10'),
    );

    $city = new Parte('Vila Nova', TipoParte::PessoaJuridica, '1');
    $joao = new Parte('João', TipoParte::PessoaFisica, '2');
    $maria = new Parte('Maria', TipoParte::PessoaFisica, '3');
    $expert = new Parte('Perito', TipoParte::PessoaFisica, '4');

    $case->addParty($city, Polo::Reu);
    $case->addParty($joao, Polo::Autor);
    $case->addParty($maria, Polo::Autor);
    $case->addParty($expert, Polo::Terceiro);

    expect($case->partiesLabel())
        ->toBe('João, Maria × Vila Nova');
});
