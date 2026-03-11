<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250311000002 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crear tabla pedidos con relación a usuarios';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE pedidos (
            id_pedido SERIAL PRIMARY KEY,
            usuario_id INTEGER NOT NULL,
            fecha TIMESTAMP NOT NULL,
            total NUMERIC(10, 2) NOT NULL,
            estado VARCHAR(50) NOT NULL,
            CONSTRAINT fk_pedidos_usuario FOREIGN KEY (usuario_id) 
                REFERENCES usuarios (id_usuario) 
                ON DELETE CASCADE
        )');
        
        $this->addSql('CREATE INDEX idx_pedidos_usuario ON pedidos (usuario_id)');
        $this->addSql('CREATE INDEX idx_pedidos_fecha ON pedidos (fecha)');
        $this->addSql('CREATE INDEX idx_pedidos_estado ON pedidos (estado)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE pedidos');
    }
}
