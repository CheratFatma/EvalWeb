<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230313104531 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE result (id INT AUTO_INCREMENT NOT NULL, student_id INT DEFAULT NULL, tp_id INT DEFAULT NULL, ue_id INT DEFAULT NULL, metha VARCHAR(60) NOT NULL, binome VARCHAR(30) NOT NULL, screen_page VARCHAR(50) NOT NULL, code_html VARCHAR(50) NOT NULL, code_css VARCHAR(50) NOT NULL, code_js VARCHAR(50) NOT NULL, screen_responsive VARCHAR(50) NOT NULL, screen_validation VARCHAR(50) NOT NULL, INDEX IDX_136AC113CB944F1A (student_id), INDEX IDX_136AC113384F0DAC (tp_id), INDEX IDX_136AC11362E883B1 (ue_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE student (id INT AUTO_INCREMENT NOT NULL, ue_id INT DEFAULT NULL, student_log VARCHAR(30) NOT NULL, lastname VARCHAR(30) NOT NULL, firstname VARCHAR(30) NOT NULL, licence VARCHAR(30) NOT NULL, groupe_tp VARCHAR(10) NOT NULL, INDEX IDX_B723AF3362E883B1 (ue_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE tp (id INT AUTO_INCREMENT NOT NULL, ue_id INT DEFAULT NULL, name_tp VARCHAR(20) NOT NULL, link VARCHAR(50) NOT NULL, css VARCHAR(20) NOT NULL, js VARCHAR(20) NOT NULL, width INT NOT NULL, height INT NOT NULL, INDEX IDX_5A8FDF3162E883B1 (ue_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE ue (id INT AUTO_INCREMENT NOT NULL, name_ue VARCHAR(30) NOT NULL, code_ue VARCHAR(30) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE result ADD CONSTRAINT FK_136AC113CB944F1A FOREIGN KEY (student_id) REFERENCES student (id)');
        $this->addSql('ALTER TABLE result ADD CONSTRAINT FK_136AC113384F0DAC FOREIGN KEY (tp_id) REFERENCES tp (id)');
        $this->addSql('ALTER TABLE result ADD CONSTRAINT FK_136AC11362E883B1 FOREIGN KEY (ue_id) REFERENCES ue (id)');
        $this->addSql('ALTER TABLE student ADD CONSTRAINT FK_B723AF3362E883B1 FOREIGN KEY (ue_id) REFERENCES ue (id)');
        $this->addSql('ALTER TABLE tp ADD CONSTRAINT FK_5A8FDF3162E883B1 FOREIGN KEY (ue_id) REFERENCES ue (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE result DROP FOREIGN KEY FK_136AC113CB944F1A');
        $this->addSql('ALTER TABLE result DROP FOREIGN KEY FK_136AC113384F0DAC');
        $this->addSql('ALTER TABLE result DROP FOREIGN KEY FK_136AC11362E883B1');
        $this->addSql('ALTER TABLE student DROP FOREIGN KEY FK_B723AF3362E883B1');
        $this->addSql('ALTER TABLE tp DROP FOREIGN KEY FK_5A8FDF3162E883B1');
        $this->addSql('DROP TABLE result');
        $this->addSql('DROP TABLE student');
        $this->addSql('DROP TABLE tp');
        $this->addSql('DROP TABLE ue');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
