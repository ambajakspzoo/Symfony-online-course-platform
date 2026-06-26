<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260626103124 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE categories (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, slug VARCHAR(64) NOT NULL, name VARCHAR(120) NOT NULL, description CLOB DEFAULT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_3AF34668989D9B62 ON categories (slug)');
        $this->addSql('CREATE TABLE courses (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, slug VARCHAR(120) NOT NULL, title VARCHAR(255) NOT NULL, description CLOB NOT NULL, price NUMERIC(10, 2) NOT NULL, level VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, duration_minutes INTEGER NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, instructor_id INTEGER NOT NULL, category_id INTEGER NOT NULL, CONSTRAINT FK_A9A55A4C8C4FC193 FOREIGN KEY (instructor_id) REFERENCES instructors (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_A9A55A4C12469DE2 FOREIGN KEY (category_id) REFERENCES categories (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_A9A55A4C989D9B62 ON courses (slug)');
        $this->addSql('CREATE INDEX IDX_A9A55A4C8C4FC193 ON courses (instructor_id)');
        $this->addSql('CREATE INDEX IDX_A9A55A4C12469DE2 ON courses (category_id)');
        $this->addSql('CREATE TABLE enrollments (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, status VARCHAR(20) NOT NULL, progress_percent INTEGER NOT NULL, enrolled_at DATETIME NOT NULL, completed_at DATETIME DEFAULT NULL, student_id INTEGER NOT NULL, course_id INTEGER NOT NULL, CONSTRAINT FK_CCD8C132CB944F1A FOREIGN KEY (student_id) REFERENCES students (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_CCD8C132591CC992 FOREIGN KEY (course_id) REFERENCES courses (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_CCD8C132CB944F1A ON enrollments (student_id)');
        $this->addSql('CREATE INDEX IDX_CCD8C132591CC992 ON enrollments (course_id)');
        $this->addSql('CREATE UNIQUE INDEX student_course_unique ON enrollments (student_id, course_id)');
        $this->addSql('CREATE TABLE instructors (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, bio CLOB DEFAULT NULL, title VARCHAR(120) DEFAULT NULL, active BOOLEAN NOT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_E35D9D21E7927C74 ON instructors (email)');
        $this->addSql('CREATE TABLE lessons (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, content CLOB DEFAULT NULL, sort_order INTEGER NOT NULL, duration_minutes INTEGER NOT NULL, is_free_preview BOOLEAN NOT NULL, course_id INTEGER NOT NULL, CONSTRAINT FK_3F4218D9591CC992 FOREIGN KEY (course_id) REFERENCES courses (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_3F4218D9591CC992 ON lessons (course_id)');
        $this->addSql('CREATE TABLE students (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_A4698DB2E7927C74 ON students (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE categories');
        $this->addSql('DROP TABLE courses');
        $this->addSql('DROP TABLE enrollments');
        $this->addSql('DROP TABLE instructors');
        $this->addSql('DROP TABLE lessons');
        $this->addSql('DROP TABLE students');
    }
}
