-- Migración: Crear tabla recepciones_stock (Entrada de mercancía)
-- Fecha: 2025-03-11

CREATE TABLE recepciones_stock (
    id_recepcion SERIAL PRIMARY KEY,
    proveedor_id INTEGER NOT NULL,
    fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_recepcion NUMERIC(10, 2) NOT NULL,
    CONSTRAINT fk_recepciones_proveedor FOREIGN KEY (proveedor_id) 
        REFERENCES proveedores (id_proveedor) 
        ON DELETE RESTRICT,
    CONSTRAINT chk_total_positivo CHECK (total_recepcion >= 0)
);

-- Índices para mejorar el rendimiento
CREATE INDEX idx_recepciones_proveedor ON recepciones_stock (proveedor_id);
CREATE INDEX idx_recepciones_fecha ON recepciones_stock (fecha);

-- Comentarios de las columnas
COMMENT ON TABLE recepciones_stock IS 'Registro de recepciones de mercancía de proveedores';
COMMENT ON COLUMN recepciones_stock.id_recepcion IS 'Identificador único de la recepción';
COMMENT ON COLUMN recepciones_stock.proveedor_id IS 'ID del proveedor que suministra (FK a proveedores)';
COMMENT ON COLUMN recepciones_stock.fecha IS 'Fecha y hora de la recepción de mercancía';
COMMENT ON COLUMN recepciones_stock.total_recepcion IS 'Monto total de la recepción/compra';
