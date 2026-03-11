-- Datos de ejemplo para categorias_tela
-- Ejecutar después de crear las tablas

INSERT INTO categorias_tela (nombre) VALUES 
    ('Algodón'),
    ('Seda'),
    ('Lino'),
    ('Sintéticos'),
    ('Lana'),
    ('Poliéster'),
    ('Mezclas'),
    ('Terciopelo'),
    ('Denim'),
    ('Satén')
ON CONFLICT (nombre) DO NOTHING;

-- Verificar las categorías insertadas
SELECT * FROM categorias_tela ORDER BY nombre;
