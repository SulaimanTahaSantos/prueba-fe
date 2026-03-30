<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260325103621 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contract_sync (id INT IDENTITY NOT NULL, erse_external_id NVARCHAR(255), status NVARCHAR(20) NOT NULL, response VARCHAR(MAX), created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, contract_id INT NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_445EBB122576E0FD ON contract_sync (contract_id)');
        $this->addSql('ALTER TABLE contract_sync ADD CONSTRAINT FK_445EBB122576E0FD FOREIGN KEY (contract_id) REFERENCES contracts (id)');
        $this->addSql('DROP TABLE contract_sync_log');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA db_accessadmin');
        $this->addSql('CREATE SCHEMA db_backupoperator');
        $this->addSql('CREATE SCHEMA db_datareader');
        $this->addSql('CREATE SCHEMA db_datawriter');
        $this->addSql('CREATE SCHEMA db_ddladmin');
        $this->addSql('CREATE SCHEMA db_denydatareader');
        $this->addSql('CREATE SCHEMA db_denydatawriter');
        $this->addSql('CREATE SCHEMA db_owner');
        $this->addSql('CREATE SCHEMA db_securityadmin');
        $this->addSql('CREATE TABLE contract_sync_log (id INT IDENTITY NOT NULL, local_contract_id INT NOT NULL, erse_external_id NVARCHAR(50) COLLATE SQL_Latin1_General_CP1_CI_AS, status NVARCHAR(20) COLLATE SQL_Latin1_General_CP1_CI_AS NOT NULL, erse_response VARCHAR(MAX) COLLATE SQL_Latin1_General_CP1_CI_AS, created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE contract_sync DROP CONSTRAINT FK_445EBB122576E0FD');
        $this->addSql('DROP TABLE contract_sync');
    }
}
