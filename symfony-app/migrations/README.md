# Migraciones de Base de Datos

## Tabla: Usuarios

### Estructura:
- **id_usuario** (PK): Identificador único autoincrementable
- **email**: Email único del usuario (VARCHAR 180)
- **roles**: Roles del usuario en formato JSON
- **password**: Contraseña hasheada (VARCHAR 255)
- **nombre**: Nombre completo del usuario (VARCHAR 255)
- **direccion_envio**: Dirección de envío (VARCHAR 500, nullable)
- **telefono**: Número de teléfono (VARCHAR 20, nullable)

## Tabla: Pedidos

### Estructura:
- **id_pedido** (PK): Identificador único autoincrementable
- **usuario_id** (FK): ID del usuario que realizó el pedido
- **fecha**: Fecha y hora del pedido (TIMESTAMP)
- **total**: Monto total del pedido (NUMERIC 10,2)
- **estado**: Estado del pedido (VARCHAR 50)

### Relaciones:
- **pedidos.usuario_id** → **usuarios.id_usuario** (ManyToOne)
  - ON DELETE CASCADE: Si se elimina un usuario, se eliminan sus pedidos

### Estados posibles:
- `pendiente`: Pedido recibido, esperando procesamiento
- `procesando`: Pedido en preparación
- `enviado`: Pedido enviado al cliente
- `entregado`: Pedido entregado exitosamente
- `cancelado`: Pedido cancelado

## Tabla: Categorias_tela

### Estructura:
- **id_categoria** (PK): Identificador único autoincrementable
- **nombre**: Nombre de la categoría (VARCHAR 100, UNIQUE)

### Ejemplos de categorías:
- Algodón
- Seda
- Lino
- Sintéticos
- Lana
- Poliéster
- Mezclas

## Tabla: Telas (Inventario/Catálogo)

### Estructura:
- **id_tela** (PK): Identificador único autoincrementable
- **categoria_id** (FK): ID de la categoría de la tela
- **nombre**: Nombre de la tela (VARCHAR 255)
- **descripcion**: Descripción detallada (TEXT, nullable)
- **ancho**: Ancho de la tela en metros (NUMERIC 10,2)
- **precio_metro**: Precio por metro (NUMERIC 10,2)
- **stock_actual_metros**: Stock disponible en metros (NUMERIC 10,2)

### Relaciones:
- **telas.categoria_id** → **categorias_tela.id_categoria** (ManyToOne)
  - ON DELETE RESTRICT: No se puede eliminar una categoría con telas asociadas

### Validaciones:
- `ancho` debe ser mayor que 0
- `precio_metro` debe ser mayor o igual a 0
- `stock_actual_metros` debe ser mayor o igual a 0

### Métodos útiles en la entidad:
- `tieneStockSuficiente(float $cantidad)`: Verifica disponibilidad
- `reducirStock(float $cantidad)`: Reduce el stock
- `aumentarStock(float $cantidad)`: Aumenta el stock

## Tabla: Detalles_pedido (Tabla intermedia de ventas)

### Estructura:
- **id_detalle** (PK): Identificador único autoincrementable
- **pedido_id** (FK): ID del pedido
- **tela_id** (FK): ID de la tela vendida
- **cantidad_metros**: Cantidad de metros vendidos (NUMERIC 10,2)
- **precio_unitario_venta**: Precio por metro al momento de la venta (NUMERIC 10,2)

### Relaciones:
- **detalles_pedido.pedido_id** → **pedidos.id_pedido** (ManyToOne)
  - ON DELETE CASCADE: Si se elimina un pedido, se eliminan sus detalles
- **detalles_pedido.tela_id** → **telas.id_tela** (ManyToOne)
  - ON DELETE RESTRICT: No se puede eliminar una tela si tiene ventas asociadas

### Validaciones:
- `cantidad_metros` debe ser mayor que 0
- `precio_unitario_venta` debe ser mayor o igual a 0

## Tabla: Pagos

### Estructura:
- **id_pago** (PK): Identificador único autoincrementable
- **pedido_id** (FK): ID del pedido asociado
- **fecha_pago**: Fecha y hora del pago (TIMESTAMP)
- **monto**: Monto del pago (NUMERIC 10,2)
- **metodo**: Método de pago (VARCHAR 50)

### Relaciones:
- **pagos.pedido_id** → **pedidos.id_pedido** (ManyToOne)
  - ON DELETE CASCADE: Si se elimina un pedido, se eliminan sus pagos

### Métodos de pago comunes:
- `Tarjeta`: Pago con tarjeta de crédito/débito
- `Transferencia`: Transferencia bancaria
- `Efectivo`: Pago en efectivo
- `PayPal`: Pago mediante PayPal
- `Bizum`: Pago mediante Bizum
- `Contra reembolso`: Pago al recibir el pedido

### Validaciones:
- `monto` debe ser mayor que 0

## Tabla: Proveedores

### Estructura:
- **id_proveedor** (PK): Identificador único autoincrementable
- **nombre**: Nombre o razón social del proveedor (VARCHAR 255)
- **contacto**: Información de contacto (VARCHAR 255, nullable)
- **direccion**: Dirección física del proveedor (VARCHAR 500, nullable)

### Notas:
- El campo `contacto` puede incluir: teléfono, email, persona de contacto

## Tabla: Recepciones_stock (Entrada de mercancía)

### Estructura:
- **id_recepcion** (PK): Identificador único autoincrementable
- **proveedor_id** (FK): ID del proveedor que suministra
- **fecha**: Fecha y hora de la recepción (TIMESTAMP)
- **total_recepcion**: Monto total de la recepción/compra (NUMERIC 10,2)

### Relaciones:
- **recepciones_stock.proveedor_id** → **proveedores.id_proveedor** (ManyToOne)
  - ON DELETE RESTRICT: No se puede eliminar un proveedor con recepciones asociadas

### Validaciones:
- `total_recepcion` debe ser mayor o igual a 0

### Notas:
- Registra las compras/recepciones de mercancía de proveedores
- Se complementa con detalles_recepcion para especificar qué telas se recibieron

## Tabla: Lineas_recepcion

### Estructura:
- **id_linea** (PK): Identificador único autoincrementable
- **recepcion_id** (FK): ID de la recepción de stock
- **tela_id** (FK): ID de la tela recibida
- **cantidad_metros**: Cantidad de metros recibidos (NUMERIC 10,2)
- **precio_compra**: Precio de compra por metro al proveedor (NUMERIC 10,2)

### Relaciones:
- **lineas_recepcion.recepcion_id** → **recepciones_stock.id_recepcion** (ManyToOne)
  - ON DELETE CASCADE: Si se elimina una recepción, se eliminan sus líneas
- **lineas_recepcion.tela_id** → **telas.id_tela** (ManyToOne)
  - ON DELETE RESTRICT: No se puede eliminar una tela con recepciones asociadas

### Validaciones:
- `cantidad_metros` debe ser mayor que 0
- `precio_compra` debe ser mayor o igual a 0

### Método útil:
- `getSubtotal()`: Calcula cantidad_metros × precio_compra

### Notas:
- Tabla intermedia que detalla qué telas se recibieron en cada recepción
- Similar a detalles_pedido pero para compras a proveedores
- Permite calcular el costo de adquisición de cada tela

## Ejecutar migraciones

### Con Docker:

```bash
# Iniciar contenedores
docker compose up -d

# Crear la base de datos (si no existe)
docker compose exec php php bin/console doctrine:database:create --if-not-exists

# Ejecutar migraciones
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

# Ver estado de migraciones
docker compose exec php php bin/console doctrine:migrations:status
```

### Sin Docker (desarrollo local):

```bash
# Crear la base de datos
php bin/console doctrine:database:create --if-not-exists

# Ejecutar migraciones
php bin/console doctrine:migrations:migrate

# Ver estado
php bin/console doctrine:migrations:status
```

### Ejecutar SQL directamente:

Si prefieres ejecutar el SQL manualmente:

```bash
# Con Docker
docker compose exec database psql -U app -d app -f /var/www/html/migrations/usuarios.sql

# O conectarte a PostgreSQL
docker compose exec database psql -U app -d app
```

Luego ejecuta el contenido de `migrations/usuarios.sql`

## Comandos útiles

```bash
# Generar nueva migración automáticamente
php bin/console doctrine:migrations:diff

# Crear migración vacía
php bin/console doctrine:migrations:generate

# Revertir última migración
php bin/console doctrine:migrations:migrate prev

# Ver SQL de una migración sin ejecutarla
php bin/console doctrine:migrations:migrate --dry-run
```

## Verificar la tabla

```sql
-- Ver estructura de la tabla
\d usuarios

-- Ver datos
SELECT * FROM usuarios;
```
