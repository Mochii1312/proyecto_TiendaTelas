# Diagrama de Base de Datos Completo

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
└──────────┬──────────────────┘
           │
           │ 1
           │
           │ OneToMany
           │
           │ N
           │
┌──────────▼──────────────────────────────────────────┐
│              DETALLES_PEDIDO                        │
├─────────────────────────────────────────────────────┤
│ PK: id_detalle (SERIAL)                             │
│ FK: pedido_id (INTEGER)                             │
│ FK: tela_id (INTEGER)                               │
│     cantidad_metros (NUMERIC 10,2)                  │
│     precio_unitario_venta (NUMERIC 10,2)            │
└──────────┬──────────────────────────────────────────┘
           │
           │ N
           │
           │ ManyToOne
           │
           │ 1
           │
┌──────────▼──────────────────┐
│         TELAS               │
├─────────────────────────────┤
│ PK: id_tela (SERIAL)        │
└─────────────────────────────┘
```

## Descripción de relaciones

### Usuario → Pedidos (OneToMany)
- Un usuario puede tener múltiples pedidos
- Un pedido pertenece a un solo usuario
- Si se elimina un usuario, se eliminan todos sus pedidos (CASCADE)

### Pedido → DetallesPedido (OneToMany)
- Un pedido puede tener múltiples detalles (líneas de venta)
- Un detalle pertenece a un solo pedido
- Si se elimina un pedido, se eliminan todos sus detalles (CASCADE)

### Tela → DetallesPedido (OneToMany)
- Una tela puede estar en múltiples detalles de pedido
- Un detalle de pedido referencia a una sola tela
- No se puede eliminar una tela si tiene ventas asociadas (RESTRICT)

## Índices creados

### Tabla usuarios:
- `idx_usuarios_email` en columna `email`

### Tabla pedidos:
- `idx_pedidos_usuario` en columna `usuario_id` (FK)
- `idx_pedidos_fecha` en columna `fecha`
- `idx_pedidos_estado` en columna `estado`

### Tabla detalles_pedido:
- `idx_detalles_pedido_pedido` en columna `pedido_id` (FK)
- `idx_detalles_pedido_tela` en columna `tela_id` (FK)

## Uso en código Symfony

### Crear un pedido completo con detalles:
```php
$usuario = $usuarioRepository->find($usuarioId);
$tela = $telaRepository->find($telaId);

// Crear pedido
$pedido = new Pedido();
$pedido->setUsuario($usuario);
$pedido->setFecha(new \DateTime());
$pedido->setEstado('pendiente');

// Crear detalle
$detalle = new DetallePedido();
$detalle->setPedido($pedido);
$detalle->setTela($tela);
$detalle->setCantidadMetros('5.50');
$detalle->setPrecioUnitarioVenta('15.99');

// Agregar detalle al pedido
$pedido->addDetallePedido($detalle);

// Calcular total
$total = $detalle->getSubtotal(); // 5.50 * 15.99
$pedido->setTotal((string)$total);

$entityManager->persist($pedido);
$entityManager->flush();
```

### Obtener detalles de un pedido:
```php
$pedido = $pedidoRepository->find($pedidoId);
$detalles = $pedido->getDetallesPedido();

foreach ($detalles as $detalle) {
    echo $detalle->getTela()->getId();
    echo $detalle->getCantidadMetros();
    echo $detalle->getPrecioUnitarioVenta();
    echo $detalle->getSubtotal();
}
```

### Calcular total del pedido:
```php
$total = 0;
foreach ($pedido->getDetallesPedido() as $detalle) {
    $total += $detalle->getSubtotal();
}
$pedido->setTotal((string)$total);
```
