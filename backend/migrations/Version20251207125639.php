<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251207125639 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE id_adresse');
        $this->addSql('ALTER TABLE competence DROP id_competence');
        $this->addSql('ALTER TABLE evenement DROP id_evenement');
        $this->addSql('ALTER TABLE mode_travail DROP id_mode_travail');
        $this->addSql('ALTER TABLE offre_emplois DROP id_offre_emploi');
        $this->addSql('ALTER TABLE type_contrat DROP id_type_contrat');
        $this->addSql('ALTER TABLE utilisateur DROP id_utilisateur');
        $this->addSql('ALTER TABLE ville DROP id_ville');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE id_adresse (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE competence ADD id_competence INT NOT NULL');
        $this->addSql('ALTER TABLE evenement ADD id_evenement INT NOT NULL');
        $this->addSql('ALTER TABLE mode_travail ADD id_mode_travail INT NOT NULL');
        $this->addSql('ALTER TABLE type_contrat ADD id_type_contrat INT NOT NULL');
        $this->addSql('ALTER TABLE utilisateur ADD id_utilisateur INT NOT NULL');
        $this->addSql('ALTER TABLE offre_emplois ADD id_offre_emploi INT NOT NULL');
        $this->addSql('ALTER TABLE ville ADD id_ville INT NOT NULL');
    }
}
