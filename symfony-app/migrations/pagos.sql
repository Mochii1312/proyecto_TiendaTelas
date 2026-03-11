-- Migración: Crear tabla pagos
-- Fecha: 2025-03-11

CREATE TABLE pagos (
    id_pago SERIAL PRIMARY KEY,
    pedido_id INTEGER NOT NULL,
    fecha_pago TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    monto NUMERIC(10, 2) NOT NULL,
    metodo VARCHAR(50) NOT NULL,
    CONSTRAINT fk_pagos_pedido FOREIGN KEY (pedido_id) 
        REFERENCES pedidos (id_pedido) 
        ON DELETE CASCADE,
    CONSTRAINT chk_monto_positivo CHECK (monto > 0)
);

-- Índices para mejorar el rendimiento
CREATE INDEX idx_pagos_pedido ON pagos (pedido_id);
CREATE INDEX idx_pagos_fecha ON pagos (fecha_pago);
CREATE INDEX idx_pagos_metodo ON pagos (metodo);

-- Comentarios de las columnas
COMMENT ON TABLE pagos IS 'Registro de pagos realizados para los pedidos';
COMMENT ON COLUMN pagos.id_pago IS 'Identificador único del pago';
COMMENT ON COLUMN pagos.pedido_id IS 'ID del pedido asociado (FK a pedidos)';
COMMENT ON COLUMN pagos.fecha_pago IS 'Fecha y hora en que se realizó el pago';
COMMENT ON COLUMN pagos.monto IS 'Monto del pago';
COMMENT ON COLUMN pagos.metodo IS 'Método de pago (Tarjeta, Transferencia, Efectivo, etc.)';

-- Métodos de pago comunes
COMMENT ON COLUMN pagos.metodo IS 'Métodos: Tarjeta, Transferencia, Efectivo, PayPal, Bizum, Contra reembolso';
