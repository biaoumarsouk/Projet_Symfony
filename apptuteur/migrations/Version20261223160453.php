<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261223160453 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE coeur (id INT AUTO_INCREMENT NOT NULL, date_envoi DATE NOT NULL, emetteur_id INT NOT NULL, destinataire_id INT NOT NULL, UNIQUE INDEX coeur_unique (emetteur_id, destinataire_id), INDEX IDX_D9AA89BD79E92E8C (emetteur_id), INDEX IDX_D9AA89BDA4F84F6E (destinataire_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE profil (id INT AUTO_INCREMENT NOT NULL, pseudo VARCHAR(50) NOT NULL, date_naissance DATE NOT NULL, ville VARCHAR(100) NOT NULL, description LONGTEXT NOT NULL, date_inscription DATETIME NOT NULL, actif TINYINT NOT NULL, UNIQUE INDEX UNIQ_E6D6B29786CC499D (pseudo), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE coeur ADD CONSTRAINT FK_D9AA89BD79E92E8C FOREIGN KEY (emetteur_id) REFERENCES profil (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE coeur ADD CONSTRAINT FK_D9AA89BDA4F84F6E FOREIGN KEY (destinataire_id) REFERENCES profil (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE coeur DROP FOREIGN KEY FK_D9AA89BD79E92E8C');
        $this->addSql('ALTER TABLE coeur DROP FOREIGN KEY FK_D9AA89BDA4F84F6E');
        $this->addSql('DROP TABLE coeur');
        $this->addSql('DROP TABLE profil');
    }
}
