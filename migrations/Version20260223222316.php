<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260223222316 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE users (id INT AUTO_INCREMENT NOT NULL, login VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, city VARCHAR(150) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_1483A5E9AA08CB10 (login), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE advice_plants DROP FOREIGN KEY `FK_F034527112998205`');
        $this->addSql('ALTER TABLE advice_plants DROP FOREIGN KEY `FK_F03452711D935652`');
        $this->addSql('ALTER TABLE advice_tags DROP FOREIGN KEY `FK_7810866012998205`');
        $this->addSql('ALTER TABLE advice_tags DROP FOREIGN KEY `FK_78108660BAD26311`');
        $this->addSql('ALTER TABLE advices DROP FOREIGN KEY `FK_8863B29812469DE2`');
        $this->addSql('DROP TABLE advice_plants');
        $this->addSql('DROP TABLE advice_tags');
        $this->addSql('DROP TABLE categories');
        $this->addSql('DROP TABLE plants');
        $this->addSql('DROP TABLE tags');
        $this->addSql('DROP INDEX UNIQ_8863B298989D9B62 ON advices');
        $this->addSql('DROP INDEX IDX_8863B29812469DE2 ON advices');
        $this->addSql('ALTER TABLE advices ADD months JSON NOT NULL, DROP title, DROP slug, DROP excerpt, DROP difficulty, DROP duration_minutes, DROP is_published, DROP published_at, DROP category_id, CHANGE content text LONGTEXT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE advice_plants (advice_id INT NOT NULL, plant_id INT NOT NULL, INDEX IDX_F03452711D935652 (plant_id), INDEX IDX_F034527112998205 (advice_id), PRIMARY KEY (advice_id, plant_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE advice_tags (advice_id INT NOT NULL, tag_id INT NOT NULL, INDEX IDX_78108660BAD26311 (tag_id), INDEX IDX_7810866012998205 (advice_id), PRIMARY KEY (advice_id, tag_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE categories (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(120) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, slug VARCHAR(150) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, description LONGTEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, is_active TINYINT DEFAULT 1 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_3AF34668989D9B62 (slug), UNIQUE INDEX UNIQ_3AF346685E237E06 (name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE plants (id INT AUTO_INCREMENT NOT NULL, common_name VARCHAR(120) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, slug VARCHAR(150) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, scientific_name VARCHAR(180) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, description LONGTEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, watering_advice LONGTEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, planting_advice LONGTEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, sowing_period VARCHAR(100) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, harvest_period VARCHAR(100) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, sun_exposure VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, is_perennial TINYINT DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_A5AEDC16989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE tags (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(80) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, slug VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_6FBC9426989D9B62 (slug), UNIQUE INDEX UNIQ_6FBC94265E237E06 (name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE advice_plants ADD CONSTRAINT `FK_F034527112998205` FOREIGN KEY (advice_id) REFERENCES advices (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advice_plants ADD CONSTRAINT `FK_F03452711D935652` FOREIGN KEY (plant_id) REFERENCES plants (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advice_tags ADD CONSTRAINT `FK_7810866012998205` FOREIGN KEY (advice_id) REFERENCES advices (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advice_tags ADD CONSTRAINT `FK_78108660BAD26311` FOREIGN KEY (tag_id) REFERENCES tags (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('DROP TABLE users');
        $this->addSql('ALTER TABLE advices ADD title VARCHAR(180) NOT NULL, ADD slug VARCHAR(200) NOT NULL, ADD excerpt VARCHAR(255) DEFAULT NULL, ADD difficulty VARCHAR(255) DEFAULT NULL, ADD duration_minutes INT DEFAULT NULL, ADD is_published TINYINT DEFAULT 0 NOT NULL, ADD published_at DATETIME DEFAULT NULL, ADD category_id INT DEFAULT NULL, DROP months, CHANGE text content LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE advices ADD CONSTRAINT `FK_8863B29812469DE2` FOREIGN KEY (category_id) REFERENCES categories (id) ON UPDATE NO ACTION ON DELETE SET NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8863B298989D9B62 ON advices (slug)');
        $this->addSql('CREATE INDEX IDX_8863B29812469DE2 ON advices (category_id)');
    }
}
