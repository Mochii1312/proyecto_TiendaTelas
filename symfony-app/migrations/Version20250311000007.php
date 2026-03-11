<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250311000007 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crear tabla pagos con relación a pedidos';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE pagos (
            id_pago SERIAL PRIMARY KEY,
            pedido_id INTEGER NOT NULL,
            fecha_pago TIMESTAMP NOT NULL,
            monto NUMERIC(10, 2) NOT NULL,
            metodo VARCHAR(50) NOT NULL,
            CONSTRAINT fk_pagos_pedido FOREIGN KEY (pedido_id) 
                REFERENCES pedidos (id_pedido) 
                ON DELETE CASCADE,
            CONSTRAINT chk_monto_positivo CHECK (monto > 0)
        )');
        
        $this->addSql('CREATE INDEX idx_pagos_pedido ON pagos (pedido_id)');
        $this->addSql('CREATE INDEX idx_pagos_fecha ON pagos (fecha_pago)');
        $this->addSql('CREATE INDEX idx_pagos_metodo ON pagos (metodo)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE pagos');
    }
}
