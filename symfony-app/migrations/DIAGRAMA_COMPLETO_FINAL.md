# Diagrama de Base de Datos - COMPLETO FINAL

## Relaciones entre tablas

```
                    FLUJO DE VENTAS                                    FLUJO DE COMPRAS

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
           │ N                                         ┌─────────────────────────────┐
           │ ManyToOne                                 │      PROVEEDORES            │
           │ 1                                         ├─────────────────────────────┤
           │                                           │ PK: id_proveedor (SERIAL)   │
┌──────────▼──────────────────┐                       │     nombre (VARCHAR 255)    │
│         TELAS               │◄──────────────────┐   │     contacto (VARCHAR 255)  │
├─────────────────────────────┤                   │   │     direccion (VARCHAR 500) │
│ PK: id_tela (SERIAL)        │                   │   └──────────┬──────────────────┘
│ FK: categoria_id (INTEGER)  │                   │              │
│     nombre (VARCHAR 255)    │                   │              │ 1
│     descripcion (TEXT)      │                   │              │ OneToMany
│     ancho (NUMERIC 10,2)    │                   │              │ N
│     precio_metro (10,2)     │                   │              │
│     stock_actual_metros     │                   │   ┌──────────▼──────────────────┐
└──────────┬──────────────────┘                   │   │   RECEPCIONES_STOCK         │
           │                                       │   ├─────────────────────────────┤
           │ N                                     │   │ PK: id_recepcion (SERIAL)   │
           │ ManyToOne                             │   │ FK: proveedor_id (INTEGER)  │
           │ 1                                     │   │     fecha (TIMESTAMP)       │
           │                                       │   │     total_recepcion (10,2)  │
┌──────────▼──────────────────┐                   │   └──────────┬──────────────────┘
│    CATEGORIAS_TELA          │                   │              │
├─────────────────────────────┤                   │              │ 1
│ PK: id_categoria (SERIAL)   │                   │              │ OneToMany
│     nombre (VARCHAR 100)    │                   │              │ N
└─────────────────────────────┘                   │              │
                                                   │   ┌──────────▼──────────────────────────────┐
                                                   │   │       LINEAS_RECEPCION                  │
                                                   │   ├─────────────────────────────────────────┤
                                                   │   │ PK: id_linea (SERIAL)                   │
                                                   │   │ FK: recepcion_id (INTEGER)              │
                                                   │   │ FK: tela_id (INTEGER)                   │
                                                   │   │     cantidad_metros (NUMERIC 10,2)      │
                                                   │   │     precio_compra (NUMERIC 10,2)        │
                                                   │   └─────────────┬───────────────────────────┘
                                                   │                 │
                                                   │                 │ N
                                                   │                 │ ManyToOne
                                                   │                 │ 1
                                                   └─────────────────┘
```

## Resumen de Relaciones

### FLUJO DE VENTAS (Lado Izquierdo)
1. **Usuario** (1) → (N) **Pedidos**
2. **Pedido** (1) → (N) **Pagos**
3. **Pedido** (1) → (N) **DetallesPedido** (N) → (1) **Tela**
4. **Tela** (N) → (1) **CategoriaTela**

### FLUJO DE COMPRAS (Lado Derecho)
1. **Proveedor** (1) → (N) **RecepcionesStock**
2. **RecepcionStock** (1) → (N) **LineasRecepcion** (N) → (1) **Tela**

### PUNTO CENTRAL: TELAS
- Las **Telas** conectan ambos flujos:
  - Se compran a proveedores (LineasRecepcion)
  - Se venden a clientes (DetallesPedido)
  - Tienen stock que aumenta con compras y disminuye con ventas

## Todas las Tablas Creadas

1. ✅ **usuarios** - Clientes del sistema
2. ✅ **pedidos** - Órdenes de compra de clientes
3. ✅ **pagos** - Pagos de pedidos
4. ✅ **detalles_pedido** - Líneas de venta
5. ✅ **categorias_tela** - Categorías de telas
6. ✅ **telas** - Inventario/catálogo
7. ✅ **proveedores** - Proveedores de telas
8. ✅ **recepciones_stock** - Recepciones de mercancía
9. ✅ **lineas_recepcion** - Líneas de compra

## Ejemplos de Uso Completos

### Registrar una compra completa a proveedor:
```php
$proveedor = $proveedorRepository->find($proveedorId);
$tela = $telaRepository->find($telaId);

// Crear recepción
$recepcion = new RecepcionStock();
$recepcion->setProveedor($proveedor);
$recepcion->setFecha(new \DateTime());

// Crear línea de recepción
$linea = new LineaRecepcion();
$linea->setRecepcion($recepcion);
$linea->setTela($tela);
$linea->setCantidadMetros('50.00');
$linea->setPrecioCompra('8.50'); // Precio de compra al proveedor

// Calcular total
$total = $linea->getSubtotal(); // 50 * 8.50 = 425.00
$recepcion->setTotalRecepcion((string)$total);

// Aumentar stock
$tela->aumentarStock(50.00);

$entityManager->persist($recepcion);
$entityManager->flush();
```

### Registrar una venta completa:
```php
$usuario = $usuarioRepository->find($usuarioId);
$tela = $telaRepository->find($telaId);

// Verificar stock
if (!$tela->tieneStockSuficiente(5.00)) {
    throw new \Exception('Stock insuficiente');
}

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
$detalle->setPrecioUnitarioVenta($tela->getPrecioMetro()); // Precio de venta

// Calcular total
$total = $detalle->getSubtotal();
$pedido->setTotal((string)$total);

// Crear pago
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

### Calcular margen de beneficio:
```php
// Obtener última compra de una tela
$ultimaLinea = $lineaRecepcionRepository->findOneBy(
    ['tela' => $tela],
    ['id' => 'DESC']
);

$precioCompra = (float)$ultimaLinea->getPrecioCompra();
$precioVenta = (float)$tela->getPrecioMetro();
$margen = $precioVenta - $precioCompra;
$porcentajeMargen = ($margen / $precioCompra) * 100;

echo "Precio compra: $precioCompra €/m";
echo "Precio venta: $precioVenta €/m";
echo "Margen: $margen €/m ($porcentajeMargen%)";
```

### Obtener historial completo de una tela:
```php
$tela = $telaRepository->find($telaId);

// Compras
$compras = $tela->getLineasRecepcion();
$totalComprado = 0;
foreach ($compras as $linea) {
    $totalComprado += (float)$linea->getCantidadMetros();
}

// Ventas
$ventas = $tela->getDetallesPedido();
$totalVendido = 0;
foreach ($ventas as $detalle) {
    $totalVendido += (float)$detalle->getCantidadMetros();
}

echo "Total comprado: $totalComprado metros";
echo "Total vendido: $totalVendido metros";
echo "Stock actual: " . $tela->getStockActualMetros() . " metros";
```

## Migraciones Disponibles

1. **Version20250311000001** - usuarios
2. **Version20250311000002** - pedidos
3. **Version20250311000003** - telas (básica)
4. **Version20250311000004** - detalles_pedido
5. **Version20250311000005** - categorias_tela
6. **Version20250311000006** - telas (completa)
7. **Version20250311000007** - pagos
8. **Version20250311000008** - proveedores
9. **Version20250311000009** - recepciones_stock
10. **Version20250311000010** - lineas_recepcion

## Ejecutar Todas las Migraciones

```bash
cd /home/usua5pc16/Escritorio/Tfg_proyecto/symfony-app
sudo docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
```
