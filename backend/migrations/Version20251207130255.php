<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251207130255 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE offre_emplois_utilisateur (offre_emplois_id INT NOT NULL, utilisateur_id INT NOT NULL, INDEX IDX_B05E525D397AAA76 (offre_emplois_id), INDEX IDX_B05E525DFB88E14F (utilisateur_id), PRIMARY KEY(offre_emplois_id, utilisateur_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE offre_emplois_utilisateur ADD CONSTRAINT FK_B05E525D397AAA76 FOREIGN KEY (offre_emplois_id) REFERENCES offre_emplois (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE offre_emplois_utilisateur ADD CONSTRAINT FK_B05E525DFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE offre_emplois_utilisateur DROP FOREIGN KEY FK_B05E525D397AAA76');
        $this->addSql('ALTER TABLE offre_emplois_utilisateur DROP FOREIGN KEY FK_B05E525DFB88E14F');
        $this->addSql('DROP TABLE offre_emplois_utilisateur');
    }
}
