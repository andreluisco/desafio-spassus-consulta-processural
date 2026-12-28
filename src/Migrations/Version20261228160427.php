<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261228160427 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Fixed lists and the last movement trigger';
    }

    public function up(Schema $schema): void
    {
        // Fixed lists: same values as the PHP enums
        $this->addSql(<<<'SQL'
            ALTER TABLE processo
            ADD CONSTRAINT processo_situacao_check
            CHECK (situacao IN ('andamento', 'aguardando', 'baixado'))
            SQL);

        $this->addSql(<<<'SQL'
            ALTER TABLE processo_parte
            ADD CONSTRAINT processo_parte_polo_check
            CHECK (polo IN ('autor', 'reu', 'terceiro', 'interessado'))
            SQL);

        $this->addSql(<<<'SQL'
            ALTER TABLE parte
            ADD CONSTRAINT parte_tipo_check
            CHECK (tipo IN ('PF', 'PJ'))
            SQL);

        // Trigger to keep processo.data_ultima_mov up to date
        $this->addSql(<<<'SQL'
            CREATE FUNCTION atualizar_data_ultima_mov() RETURNS trigger AS $$
            BEGIN
                UPDATE processo
                SET data_ultima_mov = (
                    SELECT MAX(data_movimentacao)
                    FROM movimentacao
                    WHERE processo_id = processo.id
                )
                WHERE id IN (OLD.processo_id, NEW.processo_id);

                RETURN NULL;
            END;
            $$ LANGUAGE plpgsql
            SQL);

        $this->addSql(<<<'SQL'
            CREATE TRIGGER movimentacao_data_ultima_mov
            AFTER INSERT OR UPDATE OR DELETE ON movimentacao
            FOR EACH ROW EXECUTE FUNCTION atualizar_data_ultima_mov()
            SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TRIGGER movimentacao_data_ultima_mov ON movimentacao');
        $this->addSql('DROP FUNCTION atualizar_data_ultima_mov()');
        $this->addSql('ALTER TABLE parte DROP CONSTRAINT parte_tipo_check');
        $this->addSql('ALTER TABLE processo_parte DROP CONSTRAINT processo_parte_polo_check');
        $this->addSql('ALTER TABLE processo DROP CONSTRAINT processo_situacao_check');
    }
}
