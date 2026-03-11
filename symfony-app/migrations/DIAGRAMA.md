# Diagrama de Base de Datos

## Relaciones entre tablas

```
┌─────────────────────────────┐
│        USUARIOS             │
├─────────────────────────────┤
│ PK: id_usuario (SERIAL)     │
│     email (VARCHAR 180)     │
│     roles (JSON)            │
│     password (VARCHAR 255)  │
│     nombre (VARCHAR 255)    │
│     direccion_envio (500)   │
│     telefono (VARCHAR 20)   │
└──────────┬──────────────────┘
           │
           │ 1
           │
           │ OneToMany
           │
           │ N
           │
┌──────────▼──────────────────┐
│        PEDIDOS              │
├─────────────────────────────┤
│ PK: id_pedido (SERIAL)      │
│ FK: usuario_id (INTEGER)    │
│     fecha (TIMESTAMP)       │
│     total (NUMERIC 10,2)    │
│     estado (VARCHAR 50)     │
└─────────────────────────────┘
```

## Descripción de relaciones

### Usuario → Pedidos (OneToMany)
- Un usuario puede tener múltiples pedidos
- Un pedido pertenece a un solo usuario
- Si se elimina un usuario, se eliminan todos sus pedidos (CASCADE)

## Índices creados

### Tabla usuarios:
- `idx_usuarios_email` en columna `email`

### Tabla pedidos:
- `idx_pedidos_usuario` en columna `usuario_id` (FK)
- `idx_pedidos_fecha` en columna `fecha`
- `idx_pedidos_estado` en columna `estado`

## Uso en código Symfony

### Obtener pedidos de un usuario:
```php
$usuario = $usuarioRepository->find($id);
$pedidos = $usuario->getPedidos();
```

### Crear un pedido para un usuario:
```php
$pedido = new Pedido();
$pedido->setUsuario($usuario);
$pedido->setFecha(new \DateTime());
$pedido->setTotal('99.99');
$pedido->setEstado('pendiente');

$entityManager->persist($pedido);
$entityManager->flush();
```

### Buscar pedidos por usuario:
```php
$pedidos = $pedidoRepository->findBy(['usuario' => $usuario]);
```
