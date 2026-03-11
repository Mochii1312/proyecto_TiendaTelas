<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250311000005 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crear tabla categorias_tela con campo nombre';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE categorias_tela (
            id_categoria SERIAL PRIMARY KEY,
            nombre VARCHAR(100) NOT NULL UNIQUE
        )');
        
        $this->addSql('CREATE INDEX idx_categorias_tela_nombre ON categorias_tela (nombre)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE categorias_tela');
    }
}
