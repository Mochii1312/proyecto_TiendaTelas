<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250311000008 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crear tabla proveedores';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE proveedores (
            id_proveedor SERIAL PRIMARY KEY,
            nombre VARCHAR(255) NOT NULL,
            contacto VARCHAR(255),
            direccion VARCHAR(500)
        )');
        
        $this->addSql('CREATE INDEX idx_proveedores_nombre ON proveedores (nombre)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE proveedores');
    }
}
