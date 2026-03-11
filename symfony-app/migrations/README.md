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

## Tabla: Telas

### Estructura:
- **id_tela** (PK): Identificador único autoincrementable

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
