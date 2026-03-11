-- Migración: Crear tablas categorias_tela y telas completas
-- Fecha: 2025-03-11

-- Tabla: categorias_tela
CREATE TABLE categorias_tela (
    id_categoria SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
);

-- Índice para búsquedas por nombre
CREATE INDEX idx_categorias_tela_nombre ON categorias_tela (nombre);

COMMENT ON TABLE categorias_tela IS 'Categorías de telas (ej: Algodón, Seda, Lino, Sintéticos)';
COMMENT ON COLUMN categorias_tela.id_categoria IS 'Identificador único de la categoría';
COMMENT ON COLUMN categorias_tela.nombre IS 'Nombre de la categoría (ej: Algodón, Seda, Sintéticos)';

-- Insertar categorías de ejemplo
INSERT INTO categorias_tela (nombre) VALUES 
    ('Algodón'),
    ('Seda'),
    ('Lino'),
    ('Sintéticos'),
    ('Lana'),
    ('Poliéster'),
    ('Mezclas');

-- Tabla: telas (Inventario/Catálogo completo)
CREATE TABLE telas (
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
);

-- Índices para mejorar el rendimiento
CREATE INDEX idx_telas_categoria ON telas (categoria_id);
CREATE INDEX idx_telas_nombre ON telas (nombre);
CREATE INDEX idx_telas_stock ON telas (stock_actual_metros);

-- Comentarios de las columnas
COMMENT ON TABLE telas IS 'Catálogo de telas disponibles (inventario)';
COMMENT ON COLUMN telas.id_tela IS 'Identificador único de la tela';
COMMENT ON COLUMN telas.categoria_id IS 'ID de la categoría de la tela (FK a categorias_tela)';
COMMENT ON COLUMN telas.nombre IS 'Nombre de la tela';
COMMENT ON COLUMN telas.descripcion IS 'Descripción detallada de la tela';
COMMENT ON COLUMN telas.ancho IS 'Ancho de la tela en metros';
COMMENT ON COLUMN telas.precio_metro IS 'Precio por metro de la tela';
COMMENT ON COLUMN telas.stock_actual_metros IS 'Stock disponible en metros';
