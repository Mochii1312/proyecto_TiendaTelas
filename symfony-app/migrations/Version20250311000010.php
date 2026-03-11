<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250311000010 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crear tabla lineas_recepcion con relaciones a recepciones_stock y telas';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE lineas_recepcion (
            id_linea SERIAL PRIMARY KEY,
            recepcion_id INTEGER NOT NULL,
            tela_id INTEGER NOT NULL,
            cantidad_metros NUMERIC(10, 2) NOT NULL,
            precio_compra NUMERIC(10, 2) NOT NULL,
            CONSTRAINT fk_lineas_recepcion_recepcion FOREIGN KEY (recepcion_id) 
                REFERENCES recepciones_stock (id_recepcion) 
                ON DELETE CASCADE,
            CONSTRAINT fk_lineas_recepcion_tela FOREIGN KEY (tela_id) 
                REFERENCES telas (id_tela) 
                ON DELETE RESTRICT,
            CONSTRAINT chk_cantidad_positiva CHECK (cantidad_metros > 0),
            CONSTRAINT chk_precio_compra_positivo CHECK (precio_compra >= 0)
        )');
        
        $this->addSql('CREATE INDEX idx_lineas_recepcion_recepcion ON lineas_recepcion (recepcion_id)');
        $this->addSql('CREATE INDEX idx_lineas_recepcion_tela ON lineas_recepcion (tela_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE lineas_recepcion');
    }
}
