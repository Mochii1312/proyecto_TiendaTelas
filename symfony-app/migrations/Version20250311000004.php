<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250311000004 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crear tabla detalles_pedido con relaciones a pedidos y telas';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE detalles_pedido (
            id_detalle SERIAL PRIMARY KEY,
            pedido_id INTEGER NOT NULL,
            tela_id INTEGER NOT NULL,
            cantidad_metros NUMERIC(10, 2) NOT NULL,
            precio_unitario_venta NUMERIC(10, 2) NOT NULL,
            CONSTRAINT fk_detalles_pedido_pedido FOREIGN KEY (pedido_id) 
                REFERENCES pedidos (id_pedido) 
                ON DELETE CASCADE,
            CONSTRAINT fk_detalles_pedido_tela FOREIGN KEY (tela_id) 
                REFERENCES telas (id_tela) 
                ON DELETE RESTRICT
        )');
        
        $this->addSql('CREATE INDEX idx_detalles_pedido_pedido ON detalles_pedido (pedido_id)');
        $this->addSql('CREATE INDEX idx_detalles_pedido_tela ON detalles_pedido (tela_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE detalles_pedido');
    }
}
