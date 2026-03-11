-- Migración: Crear tabla usuarios
-- Fecha: 2025-03-11

CREATE TABLE usuarios (
    id_usuario SERIAL PRIMARY KEY,
    email VARCHAR(180) NOT NULL UNIQUE,
    roles JSON NOT NULL DEFAULT '[]',
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(255) NOT NULL,
    direccion_envio VARCHAR(500),
    telefono VARCHAR(20),
    CONSTRAINT usuarios_email_unique UNIQUE (email)
);

-- Índice para búsquedas por email
CREATE INDEX idx_usuarios_email ON usuarios (email);

-- Comentarios de las columnas
COMMENT ON COLUMN usuarios.id_usuario IS 'Identificador único del usuario';
COMMENT ON COLUMN usuarios.email IS 'Email del usuario (usado para login)';
COMMENT ON COLUMN usuarios.roles IS 'Roles del usuario en formato JSON';
COMMENT ON COLUMN usuarios.password IS 'Contraseña hasheada del usuario';
COMMENT ON COLUMN usuarios.nombre IS 'Nombre completo del usuario';
COMMENT ON COLUMN usuarios.direccion_envio IS 'Dirección de envío del usuario';
COMMENT ON COLUMN usuarios.telefono IS 'Número de teléfono del usuario';
