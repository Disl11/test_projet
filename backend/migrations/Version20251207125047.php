<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251207125047 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE evenement ADD id_ville_id INT NOT NULL');
        $this->addSql('ALTER TABLE evenement ADD CONSTRAINT FK_B26681EF7E4ECA3 FOREIGN KEY (id_ville_id) REFERENCES ville (id)');
        $this->addSql('CREATE INDEX IDX_B26681EF7E4ECA3 ON evenement (id_ville_id)');
        $this->addSql('ALTER TABLE ville DROP FOREIGN KEY FK_43C3D9C32C115A61');
        $this->addSql('DROP INDEX IDX_43C3D9C32C115A61 ON ville');
        $this->addSql('ALTER TABLE ville DROP id_evenement_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE evenement DROP FOREIGN KEY FK_B26681EF7E4ECA3');
        $this->addSql('DROP INDEX IDX_B26681EF7E4ECA3 ON evenement');
        $this->addSql('ALTER TABLE evenement DROP id_ville_id');
        $this->addSql('ALTER TABLE ville ADD id_evenement_id INT NOT NULL');
        $this->addSql('ALTER TABLE ville ADD CONSTRAINT FK_43C3D9C32C115A61 FOREIGN KEY (id_evenement_id) REFERENCES evenement (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_43C3D9C32C115A61 ON ville (id_evenement_id)');
    }
}
