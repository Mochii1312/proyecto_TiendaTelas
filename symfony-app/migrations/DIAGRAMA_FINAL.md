# Diagrama de Base de Datos - Versión Final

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
└──────────┬──────────────────┘
           │
           │ 1
           │ OneToMany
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

### Tabla detalles_pedido:
- `idx_detalles_pedido_pedido` en `pedido_id` (FK)
- `idx_detalles_pedido_tela` en `tela_id` (FK)

### Tabla telas:
- `idx_telas_categoria` en `categoria_id` (FK)
- `idx_telas_nombre` en `nombre`
- `idx_telas_stock` en `stock_actual_metros`

## Ejemplos de uso

### Crear una tela con categoría:
```php
$categoria = $categoriaRepository->find($categoriaId);

$tela = new Tela();
$tela->setCategoria($categoria);
$tela->setNombre('Algodón Premium');
$tela->setDescripcion('Algodón 100% de alta calidad');
$tela->setAncho('1.50');
$tela->setPrecioMetro('12.99');
$tela->setStockActualMetros('100.00');

$entityManager->persist($tela);
$entityManager->flush();
```

### Verificar stock antes de vender:
```php
$tela = $telaRepository->find($telaId);
$cantidadRequerida = 5.5;

if ($tela->tieneStockSuficiente($cantidadRequerida)) {
    // Crear detalle de pedido
    $detalle = new DetallePedido();
    $detalle->setTela($tela);
    $detalle->setCantidadMetros((string)$cantidadRequerida);
    $detalle->setPrecioUnitarioVenta($tela->getPrecioMetro());
    
    // Reducir stock
    $tela->reducirStock($cantidadRequerida);
    
    $entityManager->persist($detalle);
    $entityManager->flush();
} else {
    throw new \Exception('Stock insuficiente');
}
```

### Obtener telas por categoría:
```php
$categoria = $categoriaRepository->find($categoriaId);
$telas = $categoria->getTelas();

foreach ($telas as $tela) {
    echo $tela->getNombre();
    echo $tela->getStockActualMetros();
}
```

### Buscar telas con stock bajo:
```php
$qb = $telaRepository->createQueryBuilder('t');
$telasStockBajo = $qb
    ->where('t.stockActualMetros < :minimo')
    ->setParameter('minimo', 10)
    ->orderBy('t.stockActualMetros', 'ASC')
    ->getQuery()
    ->getResult();
```
