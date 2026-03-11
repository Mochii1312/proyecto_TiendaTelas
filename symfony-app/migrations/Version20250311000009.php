<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250311000009 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crear tabla recepciones_stock (entrada de mercancía)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE recepciones_stock (
            id_recepcion SERIAL PRIMARY KEY,
            proveedor_id INTEGER NOT NULL,
            fecha TIMESTAMP NOT NULL,
            total_recepcion NUMERIC(10, 2) NOT NULL,
            CONSTRAINT fk_recepciones_proveedor FOREIGN KEY (proveedor_id) 
                REFERENCES proveedores (id_proveedor) 
                ON DELETE RESTRICT,
            CONSTRAINT chk_total_positivo CHECK (total_recepcion >= 0)
        )');
        
        $this->addSql('CREATE INDEX idx_recepciones_proveedor ON recepciones_stock (proveedor_id)');
        $this->addSql('CREATE INDEX idx_recepciones_fecha ON recepciones_stock (fecha)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE recepciones_stock');
    }
}
