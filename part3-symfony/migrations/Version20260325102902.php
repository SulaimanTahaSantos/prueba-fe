<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260325102902 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create clients, tariffs, contracts, meter_readings and invoices tables';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE clients (id INT IDENTITY NOT NULL, fiscal_id NVARCHAR(20) NOT NULL, full_name NVARCHAR(200) NOT NULL, email NVARCHAR(150), country NVARCHAR(2) NOT NULL, created_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_C82E741996EA36 ON clients (fiscal_id) WHERE fiscal_id IS NOT NULL');
        $this->addSql('ALTER TABLE clients ADD DEFAULT \'GETDATE()\' FOR created_at');
        $this->addSql('CREATE TABLE contracts (id INT IDENTITY NOT NULL, cups NVARCHAR(25) NOT NULL, start_date DATE NOT NULL, end_date DATE, status NVARCHAR(20) NOT NULL, created_at DATETIME2(6) NOT NULL, client_id INT NOT NULL, tariff_id INT NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_950A97319EB6921 ON contracts (client_id)');
        $this->addSql('CREATE INDEX IDX_950A97392348FD2 ON contracts (tariff_id)');
        $this->addSql('ALTER TABLE contracts ADD DEFAULT \'GETDATE()\' FOR created_at');
        $this->addSql('CREATE TABLE invoices (id INT IDENTITY NOT NULL, billing_period NVARCHAR(7) NOT NULL, total_kwh NUMERIC(12, 3), total_amount NUMERIC(10, 2), status NVARCHAR(20) NOT NULL, issued_at DATETIME2(6), created_at DATETIME2(6) NOT NULL, contract_id INT NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_6A2F2F952576E0FD ON invoices (contract_id)');
        $this->addSql('ALTER TABLE invoices ADD DEFAULT \'draft\' FOR status');
        $this->addSql('ALTER TABLE invoices ADD DEFAULT \'GETDATE()\' FOR created_at');
        $this->addSql('CREATE TABLE meter_readings (id INT IDENTITY NOT NULL, reading_date DATE NOT NULL, kwh_consumed NUMERIC(12, 3) NOT NULL, source NVARCHAR(20) NOT NULL, created_at DATETIME2(6) NOT NULL, contract_id INT NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_DFEECF932576E0FD ON meter_readings (contract_id)');
        $this->addSql('ALTER TABLE meter_readings ADD DEFAULT \'GETDATE()\' FOR created_at');
        $this->addSql('CREATE TABLE tariffs (id INT IDENTITY NOT NULL, code NVARCHAR(20) NOT NULL, description NVARCHAR(200), price_per_kwh NUMERIC(10, 6) NOT NULL, fixed_monthly NUMERIC(10, 2) NOT NULL, country NVARCHAR(2) NOT NULL, active BIT NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_352EA7AA77153098 ON tariffs (code) WHERE code IS NOT NULL');
        $this->addSql('ALTER TABLE tariffs ADD DEFAULT 0 FOR fixed_monthly');
        $this->addSql('ALTER TABLE tariffs ADD DEFAULT 1 FOR active');
        $this->addSql('ALTER TABLE contracts ADD CONSTRAINT FK_950A97319EB6921 FOREIGN KEY (client_id) REFERENCES clients (id)');
        $this->addSql('ALTER TABLE contracts ADD CONSTRAINT FK_950A97392348FD2 FOREIGN KEY (tariff_id) REFERENCES tariffs (id)');
        $this->addSql('ALTER TABLE invoices ADD CONSTRAINT FK_6A2F2F952576E0FD FOREIGN KEY (contract_id) REFERENCES contracts (id)');
        $this->addSql('ALTER TABLE meter_readings ADD CONSTRAINT FK_DFEECF932576E0FD FOREIGN KEY (contract_id) REFERENCES contracts (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contracts DROP CONSTRAINT FK_950A97319EB6921');
        $this->addSql('ALTER TABLE contracts DROP CONSTRAINT FK_950A97392348FD2');
        $this->addSql('ALTER TABLE invoices DROP CONSTRAINT FK_6A2F2F952576E0FD');
        $this->addSql('ALTER TABLE meter_readings DROP CONSTRAINT FK_DFEECF932576E0FD');
        $this->addSql('DROP TABLE clients');
        $this->addSql('DROP TABLE contracts');
        $this->addSql('DROP TABLE invoices');
        $this->addSql('DROP TABLE meter_readings');
        $this->addSql('DROP TABLE tariffs');
    }
}
