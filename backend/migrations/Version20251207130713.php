<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251207130713 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE offre_emplois ADD id_type_contrat_id INT NOT NULL');
        $this->addSql('ALTER TABLE offre_emplois ADD CONSTRAINT FK_EAC90799EC7E13B2 FOREIGN KEY (id_type_contrat_id) REFERENCES type_contrat (id)');
        $this->addSql('CREATE INDEX IDX_EAC90799EC7E13B2 ON offre_emplois (id_type_contrat_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE offre_emplois DROP FOREIGN KEY FK_EAC90799EC7E13B2');
        $this->addSql('DROP INDEX IDX_EAC90799EC7E13B2 ON offre_emplois');
        $this->addSql('ALTER TABLE offre_emplois DROP id_type_contrat_id');
    }
}
