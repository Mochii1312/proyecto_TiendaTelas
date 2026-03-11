<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250311000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crear tabla usuarios';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE usuarios (
            id_usuario SERIAL PRIMARY KEY,
            email VARCHAR(180) NOT NULL UNIQUE,
            roles JSON NOT NULL,
            password VARCHAR(255) NOT NULL,
            nombre VARCHAR(255) NOT NULL,
            direccion_envio VARCHAR(500),
            telefono VARCHAR(20)
        )');
        
        $this->addSql('CREATE INDEX idx_usuarios_email ON usuarios (email)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE usuarios');
    }
}
