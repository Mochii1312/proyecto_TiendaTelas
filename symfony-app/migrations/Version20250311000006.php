<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250311000006 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Actualizar tabla telas con todos los campos del catálogo';
    }

    public function up(Schema $schema): void
    {
        // Primero eliminar la tabla telas existente
        $this->addSql('DROP TABLE IF EXISTS telas CASCADE');
        
        // Crear tabla telas completa
        $this->addSql('CREATE TABLE telas (
            id_tela SERIAL PRIMARY KEY,
            categoria_id INTEGER NOT NULL,
            nombre VARCHAR(255) NOT NULL,
            descripcion TEXT,
            ancho NUMERIC(10, 2) NOT NULL,
            precio_metro NUMERIC(10, 2) NOT NULL,
            stock_actual_metros NUMERIC(10, 2) NOT NULL DEFAULT 0,
            CONSTRAINT fk_telas_categoria FOREIGN KEY (categoria_id) 
                REFERENCES categorias_tela (id_categoria) 
                ON DELETE RESTRICT,
            CONSTRAINT chk_ancho_positivo CHECK (ancho > 0),
            CONSTRAINT chk_precio_positivo CHECK (precio_metro >= 0),
            CONSTRAINT chk_stock_positivo CHECK (stock_actual_metros >= 0)
        )');
        
        $this->addSql('CREATE INDEX idx_telas_categoria ON telas (categoria_id)');
        $this->addSql('CREATE INDEX idx_telas_nombre ON telas (nombre)');
        $this->addSql('CREATE INDEX idx_telas_stock ON telas (stock_actual_metros)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE telas');
    }
}
