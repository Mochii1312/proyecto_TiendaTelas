-- Migración: Crear tabla pedidos
-- Fecha: 2025-03-11

CREATE TABLE pedidos (
    id_pedido SERIAL PRIMARY KEY,
    usuario_id INTEGER NOT NULL,
    fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total NUMERIC(10, 2) NOT NULL,
    estado VARCHAR(50) NOT NULL DEFAULT 'pendiente',
    CONSTRAINT fk_pedidos_usuario FOREIGN KEY (usuario_id) 
        REFERENCES usuarios (id_usuario) 
        ON DELETE CASCADE
);

-- Índices para mejorar el rendimiento
CREATE INDEX idx_pedidos_usuario ON pedidos (usuario_id);
CREATE INDEX idx_pedidos_fecha ON pedidos (fecha);
CREATE INDEX idx_pedidos_estado ON pedidos (estado);

-- Comentarios de las columnas
COMMENT ON COLUMN pedidos.id_pedido IS 'Identificador único del pedido';
COMMENT ON COLUMN pedidos.usuario_id IS 'ID del usuario que realizó el pedido (FK a usuarios)';
COMMENT ON COLUMN pedidos.fecha IS 'Fecha y hora del pedido';
COMMENT ON COLUMN pedidos.total IS 'Monto total del pedido';
COMMENT ON COLUMN pedidos.estado IS 'Estado del pedido (pendiente, procesando, enviado, entregado, cancelado)';

-- Valores de ejemplo para estados comunes
COMMENT ON TABLE pedidos IS 'Estados posibles: pendiente, procesando, enviado, entregado, cancelado';
