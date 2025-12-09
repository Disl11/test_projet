<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251207130913 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE offre_emplois ADD id_mode_travail_id INT NOT NULL');
        $this->addSql('ALTER TABLE offre_emplois ADD CONSTRAINT FK_EAC90799C27D58B2 FOREIGN KEY (id_mode_travail_id) REFERENCES mode_travail (id)');
        $this->addSql('CREATE INDEX IDX_EAC90799C27D58B2 ON offre_emplois (id_mode_travail_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE offre_emplois DROP FOREIGN KEY FK_EAC90799C27D58B2');
        $this->addSql('DROP INDEX IDX_EAC90799C27D58B2 ON offre_emplois');
        $this->addSql('ALTER TABLE offre_emplois DROP id_mode_travail_id');
    }
}
