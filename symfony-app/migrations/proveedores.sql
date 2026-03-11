-- Migración: Crear tabla proveedores
-- Fecha: 2025-03-11

CREATE TABLE proveedores (
    id_proveedor SERIAL PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    contacto VARCHAR(255),
    direccion VARCHAR(500)
);

-- Índice para búsquedas por nombre
CREATE INDEX idx_proveedores_nombre ON proveedores (nombre);

-- Comentarios de las columnas
COMMENT ON TABLE proveedores IS 'Catálogo de proveedores de telas';
COMMENT ON COLUMN proveedores.id_proveedor IS 'Identificador único del proveedor';
COMMENT ON COLUMN proveedores.nombre IS 'Nombre o razón social del proveedor';
COMMENT ON COLUMN proveedores.contacto IS 'Información de contacto (teléfono, email, persona de contacto)';
COMMENT ON COLUMN proveedores.direccion IS 'Dirección física del proveedor';

-- Datos de ejemplo (opcional)
INSERT INTO proveedores (nombre, contacto, direccion) VALUES 
    ('Textiles García S.L.', 'Tel: 912345678 - contacto@textilesgarcia.com', 'Calle Mayor 123, Madrid'),
    ('Telas del Norte', 'Tel: 943876543 - info@telasdelnorte.es', 'Polígono Industrial, Bilbao'),
    ('Importaciones Textiles', 'Tel: 934567890 - ventas@importext.com', 'Av. Diagonal 456, Barcelona')
ON CONFLICT DO NOTHING;
