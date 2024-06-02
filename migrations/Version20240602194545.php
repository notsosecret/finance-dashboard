<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240602194545 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user ADD inflation_adjustment_rate NUMERIC(10, 2) DEFAULT NULL, CHANGE savings_rate_adjustment_rate savings_rate_adjustment_rate NUMERIC(10, 2) DEFAULT NULL, CHANGE salary_adjustment_rate salary_adjustment_rate NUMERIC(10, 2) DEFAULT NULL, CHANGE asset_growth_adjustment_rate asset_growth_adjustment_rate NUMERIC(10, 2) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user DROP inflation_adjustment_rate, CHANGE savings_rate_adjustment_rate savings_rate_adjustment_rate NUMERIC(10, 2) NOT NULL, CHANGE salary_adjustment_rate salary_adjustment_rate NUMERIC(10, 2) NOT NULL, CHANGE asset_growth_adjustment_rate asset_growth_adjustment_rate NUMERIC(10, 2) NOT NULL');
    }
}
