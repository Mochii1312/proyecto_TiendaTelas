-- Migración: Crear tabla lineas_recepcion
-- Fecha: 2025-03-11

CREATE TABLE lineas_recepcion (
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
);

-- Índices para mejorar el rendimiento
CREATE INDEX idx_lineas_recepcion_recepcion ON lineas_recepcion (recepcion_id);
CREATE INDEX idx_lineas_recepcion_tela ON lineas_recepcion (tela_id);

-- Comentarios de las columnas
COMMENT ON TABLE lineas_recepcion IS 'Detalles de cada recepción de mercancía (líneas de compra)';
COMMENT ON COLUMN lineas_recepcion.id_linea IS 'Identificador único de la línea';
COMMENT ON COLUMN lineas_recepcion.recepcion_id IS 'ID de la recepción (FK a recepciones_stock)';
COMMENT ON COLUMN lineas_recepcion.tela_id IS 'ID de la tela recibida (FK a telas)';
COMMENT ON COLUMN lineas_recepcion.cantidad_metros IS 'Cantidad de metros recibidos';
COMMENT ON COLUMN lineas_recepcion.precio_compra IS 'Precio de compra por metro al proveedor';
