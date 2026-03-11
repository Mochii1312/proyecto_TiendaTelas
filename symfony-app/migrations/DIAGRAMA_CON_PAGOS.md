# Diagrama de Base de Datos - Completo con Pagos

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
           │ OneToMany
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
└──────┬───────────┬──────────┘
       │           │
       │ 1         │ 1
       │           │
       │           │ OneToMany
       │           │
       │           │ N
       │           │
       │      ┌────▼─────────────────────┐
       │      │        PAGOS             │
       │      ├──────────────────────────┤
       │      │ PK: id_pago (SERIAL)     │
       │      │ FK: pedido_id (INTEGER)  │
       │      │     fecha_pago (TIME)    │
       │      │     monto (NUMERIC 10,2) │
       │      │     metodo (VARCHAR 50)  │
       │      └──────────────────────────┘
       │
       │ OneToMany
       │ N
       │
┌──────▼──────────────────────────────────────────────┐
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
           │ ManyToOne
           │ 1
           │
┌──────────▼──────────────────┐
│         TELAS               │
├─────────────────────────────┤
│ PK: id_tela (SERIAL)        │
│ FK: categoria_id (INTEGER)  │
│     nombre (VARCHAR 255)    │
│     descripcion (TEXT)      │
│     ancho (NUMERIC 10,2)    │
│     precio_metro (10,2)     │
│     stock_actual_metros     │
└──────────┬──────────────────┘
           │
           │ N
           │ ManyToOne
           │ 1
           │
┌──────────▼──────────────────┐
│    CATEGORIAS_TELA          │
├─────────────────────────────┤
│ PK: id_categoria (SERIAL)   │
│     nombre (VARCHAR 100)    │
└─────────────────────────────┘
```

## Descripción de relaciones

### Usuario → Pedidos (OneToMany)
- Un usuario puede tener múltiples pedidos
- Un pedido pertenece a un solo usuario
- ON DELETE CASCADE: Si se elimina un usuario, se eliminan sus pedidos

### Pedido → Pagos (OneToMany)
- Un pedido puede tener múltiples pagos (pagos parciales)
- Un pago pertenece a un solo pedido
- ON DELETE CASCADE: Si se elimina un pedido, se eliminan sus pagos

### Pedido → DetallesPedido (OneToMany)
- Un pedido puede tener múltiples detalles (líneas de venta)
- Un detalle pertenece a un solo pedido
- ON DELETE CASCADE: Si se elimina un pedido, se eliminan sus detalles

### Tela → DetallesPedido (OneToMany)
- Una tela puede estar en múltiples detalles de pedido
- Un detalle de pedido referencia a una sola tela
- ON DELETE RESTRICT: No se puede eliminar una tela con ventas

### CategoriaTela → Telas (OneToMany)
- Una categoría puede tener múltiples telas
- Una tela pertenece a una sola categoría
- ON DELETE RESTRICT: No se puede eliminar una categoría con telas

## Índices creados

### Tabla usuarios:
- `idx_usuarios_email` en `email`

### Tabla pedidos:
- `idx_pedidos_usuario` en `usuario_id` (FK)
- `idx_pedidos_fecha` en `fecha`
- `idx_pedidos_estado` en `estado`

### Tabla pagos:
- `idx_pagos_pedido` en `pedido_id` (FK)
- `idx_pagos_fecha` en `fecha_pago`
- `idx_pagos_metodo` en `metodo`

### Tabla detalles_pedido:
- `idx_detalles_pedido_pedido` en `pedido_id` (FK)
- `idx_detalles_pedido_tela` en `tela_id` (FK)

### Tabla telas:
- `idx_telas_categoria` en `categoria_id` (FK)
- `idx_telas_nombre` en `nombre`
- `idx_telas_stock` en `stock_actual_metros`

### Tabla categorias_tela:
- `idx_categorias_tela_nombre` en `nombre`

## Ejemplos de uso

### Registrar un pago para un pedido:
```php
$pedido = $pedidoRepository->find($pedidoId);

$pago = new Pago();
$pago->setPedido($pedido);
$pago->setFechaPago(new \DateTime());
$pago->setMonto('50.00');
$pago->setMetodo('Tarjeta');

$entityManager->persist($pago);
$entityManager->flush();
```

### Obtener todos los pagos de un pedido:
```php
$pedido = $pedidoRepository->find($pedidoId);
$pagos = $pedido->getPagos();

$totalPagado = 0;
foreach ($pagos as $pago) {
    $totalPagado += (float)$pago->getMonto();
    echo $pago->getMetodo() . ': ' . $pago->getMonto();
}

// Verificar si está completamente pagado
$totalPedido = (float)$pedido->getTotal();
$estaPagado = $totalPagado >= $totalPedido;
```

### Crear un pedido completo con pago:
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
$detalle->setCantidadMetros('5.00');
$detalle->setPrecioUnitarioVenta($tela->getPrecioMetro());

// Calcular total
$total = $detalle->getSubtotal();
$pedido->setTotal((string)$total);

// Registrar pago
$pago = new Pago();
$pago->setPedido($pedido);
$pago->setFechaPago(new \DateTime());
$pago->setMonto((string)$total);
$pago->setMetodo('Tarjeta');

// Reducir stock
$tela->reducirStock(5.00);

$entityManager->persist($pedido);
$entityManager->persist($pago);
$entityManager->flush();
```

### Buscar pagos por método:
```php
$pagosTarjeta = $pagoRepository->findBy(['metodo' => 'Tarjeta']);

// O con query builder
$qb = $pagoRepository->createQueryBuilder('p');
$pagosRecientes = $qb
    ->where('p.fechaPago >= :fecha')
    ->setParameter('fecha', new \DateTime('-30 days'))
    ->orderBy('p.fechaPago', 'DESC')
    ->getQuery()
    ->getResult();
```
