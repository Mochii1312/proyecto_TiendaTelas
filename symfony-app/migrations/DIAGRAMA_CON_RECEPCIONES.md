# Diagrama de Base de Datos - Con Recepciones de Stock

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
       │           │ OneToMany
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


┌─────────────────────────────┐
│      PROVEEDORES            │
├─────────────────────────────┤
│ PK: id_proveedor (SERIAL)   │
│     nombre (VARCHAR 255)    │
│     contacto (VARCHAR 255)  │
│     direccion (VARCHAR 500) │
└──────────┬──────────────────┘
           │
           │ 1
           │ OneToMany
           │ N
           │
┌──────────▼──────────────────┐
│   RECEPCIONES_STOCK         │
├─────────────────────────────┤
│ PK: id_recepcion (SERIAL)   │
│ FK: proveedor_id (INTEGER)  │
│     fecha (TIMESTAMP)       │
│     total_recepcion (10,2)  │
└─────────────────────────────┘
```

## Descripción de relaciones

### Flujo de Ventas (Lado Izquierdo)

#### Usuario → Pedidos (OneToMany)
- Un usuario puede tener múltiples pedidos
- Un pedido pertenece a un solo usuario
- ON DELETE CASCADE

#### Pedido → Pagos (OneToMany)
- Un pedido puede tener múltiples pagos
- Un pago pertenece a un solo pedido
- ON DELETE CASCADE

#### Pedido → DetallesPedido (OneToMany)
- Un pedido puede tener múltiples detalles
- Un detalle pertenece a un solo pedido
- ON DELETE CASCADE

#### Tela → DetallesPedido (OneToMany)
- Una tela puede estar en múltiples detalles
- Un detalle referencia a una sola tela
- ON DELETE RESTRICT

#### CategoriaTela → Telas (OneToMany)
- Una categoría puede tener múltiples telas
- Una tela pertenece a una sola categoría
- ON DELETE RESTRICT

### Flujo de Compras (Lado Derecho)

#### Proveedor → RecepcionesStock (OneToMany)
- Un proveedor puede tener múltiples recepciones
- Una recepción pertenece a un solo proveedor
- ON DELETE RESTRICT

## Índices creados

### Tabla recepciones_stock:
- `idx_recepciones_proveedor` en `proveedor_id` (FK)
- `idx_recepciones_fecha` en `fecha`

## Ejemplos de uso

### Registrar una recepción de mercancía:
```php
$proveedor = $proveedorRepository->find($proveedorId);

$recepcion = new RecepcionStock();
$recepcion->setProveedor($proveedor);
$recepcion->setFecha(new \DateTime());
$recepcion->setTotalRecepcion('1500.00');

$entityManager->persist($recepcion);
$entityManager->flush();
```

### Obtener todas las recepciones de un proveedor:
```php
$proveedor = $proveedorRepository->find($proveedorId);
$recepciones = $proveedor->getRecepcionesStock();

$totalComprado = 0;
foreach ($recepciones as $recepcion) {
    $totalComprado += (float)$recepcion->getTotalRecepcion();
    echo $recepcion->getFecha()->format('Y-m-d') . ': ' . $recepcion->getTotalRecepcion();
}
```

### Buscar recepciones por fecha:
```php
$qb = $recepcionRepository->createQueryBuilder('r');
$recepcionesRecientes = $qb
    ->where('r.fecha >= :fecha')
    ->setParameter('fecha', new \DateTime('-30 days'))
    ->orderBy('r.fecha', 'DESC')
    ->getQuery()
    ->getResult();
```

### Obtener recepciones con información del proveedor:
```php
$qb = $recepcionRepository->createQueryBuilder('r');
$recepciones = $qb
    ->select('r', 'p')
    ->join('r.proveedor', 'p')
    ->where('r.fecha BETWEEN :inicio AND :fin')
    ->setParameter('inicio', new \DateTime('first day of this month'))
    ->setParameter('fin', new \DateTime('last day of this month'))
    ->getQuery()
    ->getResult();

foreach ($recepciones as $recepcion) {
    echo $recepcion->getProveedor()->getNombre();
    echo $recepcion->getTotalRecepcion();
}
```

## Flujo completo de negocio

### Compra a proveedor:
1. Crear RecepcionStock
2. Crear DetallesRecepcion (próxima tabla)
3. Aumentar stock de telas

### Venta a cliente:
1. Crear Pedido
2. Crear DetallesPedido
3. Reducir stock de telas
4. Crear Pago(s)
