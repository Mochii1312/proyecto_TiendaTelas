# Resumen de Tablas - Base de Datos Completa

## Tablas Creadas

### 1. **usuarios**
- Gestión de usuarios del sistema
- Campos: id_usuario, email, roles, password, nombre, direccion_envio, telefono
- Implementa UserInterface para autenticación

### 2. **pedidos**
- Registro de pedidos de clientes
- Campos: id_pedido, usuario_id (FK), fecha, total, estado
- Relación: ManyToOne con usuarios

### 3. **categorias_tela**
- Categorías de telas (Algodón, Seda, etc.)
- Campos: id_categoria, nombre
- Datos de ejemplo incluidos

### 4. **telas**
- Catálogo/inventario de telas
- Campos: id_tela, categoria_id (FK), nombre, descripcion, ancho, precio_metro, stock_actual_metros
- Relación: ManyToOne con categorias_tela
- Métodos: tieneStockSuficiente(), reducirStock(), aumentarStock()

### 5. **detalles_pedido**
- Líneas de venta (tabla intermedia)
- Campos: id_detalle, pedido_id (FK), tela_id (FK), cantidad_metros, precio_unitario_venta
- Relaciones: ManyToOne con pedidos y telas
- Método: getSubtotal()

### 6. **pagos**
- Registro de pagos de pedidos
- Campos: id_pago, pedido_id (FK), fecha_pago, monto, metodo
- Relación: ManyToOne con pedidos
- Métodos de pago: Tarjeta, Transferencia, Efectivo, PayPal, Bizum

### 7. **proveedores**
- Catálogo de proveedores de telas
- Campos: id_proveedor, nombre, contacto, direccion
- Tabla independiente (para futuras compras)

## Diagrama de Relaciones

```
USUARIOS (1) ──→ (N) PEDIDOS (1) ──┬──→ (N) DETALLES_PEDIDO (N) ──→ (1) TELAS (N) ──→ (1) CATEGORIAS_TELA
                                   │
                                   └──→ (N) PAGOS

PROVEEDORES (tabla independiente)
```

## Migraciones Disponibles

1. **Version20250311000001** - Crear tabla usuarios
2. **Version20250311000002** - Crear tabla pedidos
3. **Version20250311000003** - Crear tabla telas (básica)
4. **Version20250311000004** - Crear tabla detalles_pedido
5. **Version20250311000005** - Crear tabla categorias_tela
6. **Version20250311000006** - Actualizar tabla telas (completa)
7. **Version20250311000007** - Crear tabla pagos
8. **Version20250311000008** - Crear tabla proveedores

## Ejecutar Todas las Migraciones

```bash
cd /home/usua5pc16/Escritorio/Tfg_proyecto/symfony-app

# Reconstruir contenedores con PHP 8.4
sudo ./reconstruir-contenedores.sh

# O manualmente:
sudo docker compose down
sudo docker compose build --no-cache php
sudo docker compose up -d
sleep 10
sudo docker compose exec php composer install
sudo docker compose exec php php bin/console doctrine:database:create --if-not-exists
sudo docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
```

## Verificar Tablas Creadas

```bash
# Conectarse a la base de datos
sudo docker compose exec database psql -U app -d app

# Ver todas las tablas
\dt

# Ver estructura de una tabla
\d usuarios
\d pedidos
\d telas
\d detalles_pedido
\d pagos
\d proveedores
\d categorias_tela

# Salir
\q
```

## Insertar Datos de Ejemplo

```bash
# Categorías de telas
sudo docker compose exec database psql -U app -d app -f /var/www/html/migrations/datos_ejemplo_categorias.sql

# Proveedores (opcional)
sudo docker compose exec database psql -U app -d app -f /var/www/html/migrations/proveedores.sql
```

## Índices Creados

### usuarios
- idx_usuarios_email

### pedidos
- idx_pedidos_usuario
- idx_pedidos_fecha
- idx_pedidos_estado

### categorias_tela
- idx_categorias_tela_nombre

### telas
- idx_telas_categoria
- idx_telas_nombre
- idx_telas_stock

### detalles_pedido
- idx_detalles_pedido_pedido
- idx_detalles_pedido_tela

### pagos
- idx_pagos_pedido
- idx_pagos_fecha
- idx_pagos_metodo

### proveedores
- idx_proveedores_nombre

## Validaciones y Constraints

### Check Constraints:
- telas.ancho > 0
- telas.precio_metro >= 0
- telas.stock_actual_metros >= 0
- detalles_pedido.cantidad_metros > 0
- detalles_pedido.precio_unitario_venta >= 0
- pagos.monto > 0

### Foreign Keys:
- pedidos.usuario_id → usuarios.id_usuario (CASCADE)
- telas.categoria_id → categorias_tela.id_categoria (RESTRICT)
- detalles_pedido.pedido_id → pedidos.id_pedido (CASCADE)
- detalles_pedido.tela_id → telas.id_tela (RESTRICT)
- pagos.pedido_id → pedidos.id_pedido (CASCADE)

## Próximos Pasos

Con estas tablas puedes:
1. ✅ Gestionar usuarios y autenticación
2. ✅ Crear y gestionar pedidos
3. ✅ Mantener inventario de telas
4. ✅ Registrar ventas (detalles_pedido)
5. ✅ Procesar pagos
6. ✅ Gestionar proveedores

Para funcionalidad adicional, podrías agregar:
- Tabla de compras a proveedores
- Tabla de movimientos de stock
- Tabla de devoluciones
- Tabla de descuentos/promociones
