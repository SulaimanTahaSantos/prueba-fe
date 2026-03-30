<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260325105120 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename contract_sync.response → erse_response; shrink erse_external_id to 50 chars';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('EXEC [sp_rename] N\'contract_sync.response\', N\'erse_response\'');
        $this->addSql('ALTER TABLE contract_sync ALTER COLUMN erse_external_id NVARCHAR(50)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('EXEC [sp_rename] N\'contract_sync.erse_response\', N\'response\'');
        $this->addSql('ALTER TABLE contract_sync ALTER COLUMN erse_external_id NVARCHAR(255)');
    }
}
