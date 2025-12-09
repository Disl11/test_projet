<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251207112904 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE competence (id INT AUTO_INCREMENT NOT NULL, id_competence INT NOT NULL, outil_programation VARCHAR(100) DEFAULT NULL, langauage_parler VARCHAR(200) DEFAULT NULL, niveau_etude VARCHAR(100) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE evenement (id INT AUTO_INCREMENT NOT NULL, id_evenement INT NOT NULL, nom_entreprise VARCHAR(250) DEFAULT NULL, nom_evenement VARCHAR(255) DEFAULT NULL, adresse VARCHAR(250) DEFAULT NULL, code_postal VARCHAR(250) DEFAULT NULL, date_horraire DATETIME DEFAULT NULL, description VARCHAR(255) DEFAULT NULL, nombre_participant INT DEFAULT NULL, data_publication DATE DEFAULT NULL, status_evenement VARCHAR(250) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE id_adresse (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE mode_travail (id INT AUTO_INCREMENT NOT NULL, id_mode_travail INT NOT NULL, nom_mode_travail VARCHAR(150) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE offre_emplois (id INT AUTO_INCREMENT NOT NULL, id_offre_emploi INT NOT NULL, nom_entreprise VARCHAR(250) DEFAULT NULL, adresse VARCHAR(255) DEFAULT NULL, code_postal VARCHAR(5) DEFAULT NULL, nom_post VARCHAR(255) DEFAULT NULL, description_post LONGTEXT DEFAULT NULL, salaire INT DEFAULT NULL, nombre_candidature INT DEFAULT NULL, data_publication DATE DEFAULT NULL, statu_emploi VARCHAR(250) DEFAULT NULL, duree_mission INT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE type_contrat (id INT AUTO_INCREMENT NOT NULL, id_type_contrat INT NOT NULL, nom_contrat VARCHAR(150) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE ville (id INT AUTO_INCREMENT NOT NULL, id_ville INT NOT NULL, nom_ville VARCHAR(250) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE competence');
        $this->addSql('DROP TABLE evenement');
        $this->addSql('DROP TABLE id_adresse');
        $this->addSql('DROP TABLE mode_travail');
        $this->addSql('DROP TABLE offre_emplois');
        $this->addSql('DROP TABLE type_contrat');
        $this->addSql('DROP TABLE ville');
    }
}
