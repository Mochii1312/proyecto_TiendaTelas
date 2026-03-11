-- Migración: Crear tablas telas y detalles_pedido
-- Fecha: 2025-03-11

-- Tabla: telas
CREATE TABLE telas (
    id_tela SERIAL PRIMARY KEY
);

COMMENT ON TABLE telas IS 'Catálogo de telas disponibles';
COMMENT ON COLUMN telas.id_tela IS 'Identificador único de la tela';

-- Tabla: detalles_pedido (tabla intermedia de ventas)
CREATE TABLE detalles_pedido (
    id_detalle SERIAL PRIMARY KEY,
    pedido_id INTEGER NOT NULL,
    tela_id INTEGER NOT NULL,
    cantidad_metros NUMERIC(10, 2) NOT NULL CHECK (cantidad_metros > 0),
    precio_unitario_venta NUMERIC(10, 2) NOT NULL CHECK (precio_unitario_venta >= 0),
    CONSTRAINT fk_detalles_pedido_pedido FOREIGN KEY (pedido_id) 
        REFERENCES pedidos (id_pedido) 
        ON DELETE CASCADE,
    CONSTRAINT fk_detalles_pedido_tela FOREIGN KEY (tela_id) 
        REFERENCES telas (id_tela) 
        ON DELETE RESTRICT
);

-- Índices para mejorar el rendimiento
CREATE INDEX idx_detalles_pedido_pedido ON detalles_pedido (pedido_id);
CREATE INDEX idx_detalles_pedido_tela ON detalles_pedido (tela_id);

-- Comentarios de las columnas
COMMENT ON TABLE detalles_pedido IS 'Detalles de cada pedido (líneas de venta)';
COMMENT ON COLUMN detalles_pedido.id_detalle IS 'Identificador único del detalle';
COMMENT ON COLUMN detalles_pedido.pedido_id IS 'ID del pedido (FK a pedidos)';
COMMENT ON COLUMN detalles_pedido.tela_id IS 'ID de la tela vendida (FK a telas)';
COMMENT ON COLUMN detalles_pedido.cantidad_metros IS 'Cantidad de metros vendidos';
COMMENT ON COLUMN detalles_pedido.precio_unitario_venta IS 'Precio por metro al momento de la venta';
