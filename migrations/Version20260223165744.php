<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260223165744 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE advices (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(180) NOT NULL, slug VARCHAR(200) NOT NULL, excerpt VARCHAR(255) DEFAULT NULL, content LONGTEXT NOT NULL, difficulty VARCHAR(255) DEFAULT NULL, duration_minutes INT DEFAULT NULL, is_published TINYINT DEFAULT 0 NOT NULL, published_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, category_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_8863B298989D9B62 (slug), INDEX IDX_8863B29812469DE2 (category_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE advice_tags (advice_id INT NOT NULL, tag_id INT NOT NULL, INDEX IDX_7810866012998205 (advice_id), INDEX IDX_78108660BAD26311 (tag_id), PRIMARY KEY (advice_id, tag_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE advice_plants (advice_id INT NOT NULL, plant_id INT NOT NULL, INDEX IDX_F034527112998205 (advice_id), INDEX IDX_F03452711D935652 (plant_id), PRIMARY KEY (advice_id, plant_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE categories (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(120) NOT NULL, slug VARCHAR(150) NOT NULL, description LONGTEXT DEFAULT NULL, is_active TINYINT DEFAULT 1 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_3AF346685E237E06 (name), UNIQUE INDEX UNIQ_3AF34668989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE plants (id INT AUTO_INCREMENT NOT NULL, common_name VARCHAR(120) NOT NULL, slug VARCHAR(150) NOT NULL, scientific_name VARCHAR(180) DEFAULT NULL, description LONGTEXT DEFAULT NULL, watering_advice LONGTEXT DEFAULT NULL, planting_advice LONGTEXT DEFAULT NULL, sowing_period VARCHAR(100) DEFAULT NULL, harvest_period VARCHAR(100) DEFAULT NULL, sun_exposure VARCHAR(255) DEFAULT NULL, is_perennial TINYINT DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_A5AEDC16989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tags (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(80) NOT NULL, slug VARCHAR(100) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_6FBC94265E237E06 (name), UNIQUE INDEX UNIQ_6FBC9426989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE advices ADD CONSTRAINT FK_8863B29812469DE2 FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE advice_tags ADD CONSTRAINT FK_7810866012998205 FOREIGN KEY (advice_id) REFERENCES advices (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advice_tags ADD CONSTRAINT FK_78108660BAD26311 FOREIGN KEY (tag_id) REFERENCES tags (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advice_plants ADD CONSTRAINT FK_F034527112998205 FOREIGN KEY (advice_id) REFERENCES advices (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE advice_plants ADD CONSTRAINT FK_F03452711D935652 FOREIGN KEY (plant_id) REFERENCES plants (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE advices DROP FOREIGN KEY FK_8863B29812469DE2');
        $this->addSql('ALTER TABLE advice_tags DROP FOREIGN KEY FK_7810866012998205');
        $this->addSql('ALTER TABLE advice_tags DROP FOREIGN KEY FK_78108660BAD26311');
        $this->addSql('ALTER TABLE advice_plants DROP FOREIGN KEY FK_F034527112998205');
        $this->addSql('ALTER TABLE advice_plants DROP FOREIGN KEY FK_F03452711D935652');
        $this->addSql('DROP TABLE advices');
        $this->addSql('DROP TABLE advice_tags');
        $this->addSql('DROP TABLE advice_plants');
        $this->addSql('DROP TABLE categories');
        $this->addSql('DROP TABLE plants');
        $this->addSql('DROP TABLE tags');
    }
}
