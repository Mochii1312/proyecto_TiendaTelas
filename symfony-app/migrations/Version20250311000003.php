<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250311000003 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crear tabla telas';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE telas (
            id_tela SERIAL PRIMARY KEY
        )');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE telas');
    }
}
