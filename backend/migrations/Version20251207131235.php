<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251207131235 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE utilisateur_competence (utilisateur_id INT NOT NULL, competence_id INT NOT NULL, INDEX IDX_A66CAA69FB88E14F (utilisateur_id), INDEX IDX_A66CAA6915761DAB (competence_id), PRIMARY KEY(utilisateur_id, competence_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE utilisateur_competence ADD CONSTRAINT FK_A66CAA69FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE utilisateur_competence ADD CONSTRAINT FK_A66CAA6915761DAB FOREIGN KEY (competence_id) REFERENCES competence (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE utilisateur_competence DROP FOREIGN KEY FK_A66CAA69FB88E14F');
        $this->addSql('ALTER TABLE utilisateur_competence DROP FOREIGN KEY FK_A66CAA6915761DAB');
        $this->addSql('DROP TABLE utilisateur_competence');
    }
}
