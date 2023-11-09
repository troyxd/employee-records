<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20231109223540 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE employee_role (employee_id INT NOT NULL, role_id INT NOT NULL, PRIMARY KEY(employee_id, role_id))');
        $this->addSql('CREATE INDEX IDX_E2B0C02D8C03F15C ON employee_role (employee_id)');
        $this->addSql('CREATE INDEX IDX_E2B0C02DD60322AC ON employee_role (role_id)');
        $this->addSql('ALTER TABLE employee_role ADD CONSTRAINT FK_E2B0C02D8C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE employee_role ADD CONSTRAINT FK_E2B0C02DD60322AC FOREIGN KEY (role_id) REFERENCES role (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE account ADD username VARCHAR(100) NOT NULL');
        $this->addSql('ALTER TABLE account ADD password VARCHAR(100) NOT NULL');
        $this->addSql('ALTER TABLE account DROP name');
        $this->addSql('ALTER TABLE account DROP type');
        $this->addSql('ALTER TABLE account ADD CONSTRAINT FK_7D3656A48C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_7D3656A48C03F15C ON account (employee_id)');
        $this->addSql('ALTER TABLE employee ALTER name TYPE VARCHAR(100)');
        $this->addSql('ALTER TABLE employee ALTER photo TYPE VARCHAR(100)');
        $this->addSql('ALTER TABLE employee ALTER alt TYPE VARCHAR(100)');
        $this->addSql('ALTER TABLE employee ALTER email TYPE VARCHAR(100)');
        $this->addSql('ALTER TABLE employee ALTER phone_number TYPE VARCHAR(20)');
        $this->addSql('ALTER TABLE employee ALTER webpage DROP NOT NULL');
        $this->addSql('ALTER TABLE employee ALTER webpage TYPE VARCHAR(100)');
        $this->addSql('ALTER TABLE role ALTER name TYPE VARCHAR(100)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE employee_role DROP CONSTRAINT FK_E2B0C02D8C03F15C');
        $this->addSql('ALTER TABLE employee_role DROP CONSTRAINT FK_E2B0C02DD60322AC');
        $this->addSql('DROP TABLE employee_role');
        $this->addSql('ALTER TABLE role ALTER name TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE account DROP CONSTRAINT FK_7D3656A48C03F15C');
        $this->addSql('DROP INDEX IDX_7D3656A48C03F15C');
        $this->addSql('ALTER TABLE account ADD name VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE account ADD type VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE account DROP username');
        $this->addSql('ALTER TABLE account DROP password');
        $this->addSql('ALTER TABLE employee ALTER name TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE employee ALTER photo TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE employee ALTER alt TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE employee ALTER email TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE employee ALTER phone_number TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE employee ALTER webpage SET NOT NULL');
        $this->addSql('ALTER TABLE employee ALTER webpage TYPE VARCHAR(255)');
    }
}
