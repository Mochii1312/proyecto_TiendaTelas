# Documentación de API - Controladores

## Controladores Creados

Todos los controladores están bajo el prefijo `/api` y devuelven respuestas en formato JSON.

---

## 1. UsuarioController

**Base URL:** `/api/usuarios`

### Endpoints:

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/api/usuarios` | index | Listar todos los usuarios |
| GET | `/api/usuarios/{id}` | show | Obtener un usuario |
| POST | `/api/usuarios` | create | Crear un usuario |
| PUT | `/api/usuarios/{id}` | update | Actualizar un usuario |
| DELETE | `/api/usuarios/{id}` | delete | Eliminar un usuario |

### Ejemplo POST (Crear usuario):
```json
{
  "email": "usuario@example.com",
  "password": "password123",
  "nombre": "Juan Pérez",
  "direccion_envio": "Calle Mayor 123",
  "telefono": "912345678",
  "roles": ["ROLE_USER"]
}
```

---

## 2. PedidoController

**Base URL:** `/api/pedidos`

### Endpoints:

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/api/pedidos` | index | Listar todos los pedidos |
| GET | `/api/pedidos/{id}` | show | Obtener un pedido |
| POST | `/api/pedidos` | create | Crear un pedido |
| PUT | `/api/pedidos/{id}` | update | Actualizar un pedido |
| DELETE | `/api/pedidos/{id}` | delete | Eliminar un pedido |
| GET | `/api/pedidos/usuario/{id}` | byUsuario | Pedidos de un usuario |

### Ejemplo POST (Crear pedido):
```json
{
  "usuario_id": 1,
  "fecha": "2025-03-11",
  "total": "150.50",
  "estado": "pendiente"
}
```

---

## 3. CategoriaTelaController

**Base URL:** `/api/categorias-tela`

### Endpoints:

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/api/categorias-tela` | index | Listar todas las categorías |
| GET | `/api/categorias-tela/{id}` | show | Obtener una categoría |
| POST | `/api/categorias-tela` | create | Crear una categoría |
| PUT | `/api/categorias-tela/{id}` | update | Actualizar una categoría |
| DELETE | `/api/categorias-tela/{id}` | delete | Eliminar una categoría |

### Ejemplo POST (Crear categoría):
```json
{
  "nombre": "Algodón"
}
```

---

## 4. TelaController

**Base URL:** `/api/telas`

### Endpoints:

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/api/telas` | index | Listar todas las telas |
| GET | `/api/telas/{id}` | show | Obtener una tela |
| POST | `/api/telas` | create | Crear una tela |
| PUT | `/api/telas/{id}` | update | Actualizar una tela |
| DELETE | `/api/telas/{id}` | delete | Eliminar una tela |
| GET | `/api/telas/categoria/{id}` | byCategoria | Telas de una categoría |
| GET | `/api/telas/stock-bajo/{minimo}` | stockBajo | Telas con stock bajo |

### Ejemplo POST (Crear tela):
```json
{
  "categoria_id": 1,
  "nombre": "Algodón Premium",
  "descripcion": "Algodón 100% de alta calidad",
  "ancho": "1.50",
  "precio_metro": "12.99",
  "stock_actual_metros": "100.00"
}
```

---

## 5. DetallePedidoController

**Base URL:** `/api/detalles-pedido`

### Endpoints:

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/api/detalles-pedido` | index | Listar todos los detalles |
| GET | `/api/detalles-pedido/{id}` | show | Obtener un detalle |
| POST | `/api/detalles-pedido` | create | Crear un detalle (reduce stock) |
| PUT | `/api/detalles-pedido/{id}` | update | Actualizar un detalle |
| DELETE | `/api/detalles-pedido/{id}` | delete | Eliminar un detalle (devuelve stock) |
| GET | `/api/detalles-pedido/pedido/{id}` | byPedido | Detalles de un pedido |

### Ejemplo POST (Crear detalle):
```json
{
  "pedido_id": 1,
  "tela_id": 1,
  "cantidad_metros": "5.50",
  "precio_unitario_venta": "12.99"
}
```

**Nota:** Al crear un detalle, automáticamente se reduce el stock de la tela.

---

## 6. PagoController

**Base URL:** `/api/pagos`

### Endpoints:

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/api/pagos` | index | Listar todos los pagos |
| GET | `/api/pagos/{id}` | show | Obtener un pago |
| POST | `/api/pagos` | create | Crear un pago |
| PUT | `/api/pagos/{id}` | update | Actualizar un pago |
| DELETE | `/api/pagos/{id}` | delete | Eliminar un pago |
| GET | `/api/pagos/pedido/{id}` | byPedido | Pagos de un pedido |
| GET | `/api/pagos/metodo/{metodo}` | byMetodo | Pagos por método |

### Ejemplo POST (Crear pago):
```json
{
  "pedido_id": 1,
  "fecha_pago": "2025-03-11",
  "monto": "150.50",
  "metodo": "Tarjeta"
}
```

---

## 7. ProveedorController

**Base URL:** `/api/proveedores`

### Endpoints:

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/api/proveedores` | index | Listar todos los proveedores |
| GET | `/api/proveedores/{id}` | show | Obtener un proveedor |
| POST | `/api/proveedores` | create | Crear un proveedor |
| PUT | `/api/proveedores/{id}` | update | Actualizar un proveedor |
| DELETE | `/api/proveedores/{id}` | delete | Eliminar un proveedor |

### Ejemplo POST (Crear proveedor):
```json
{
  "nombre": "Textiles García S.L.",
  "contacto": "Tel: 912345678 - contacto@textilesgarcia.com",
  "direccion": "Calle Mayor 123, Madrid"
}
```

---

## 8. RecepcionStockController

**Base URL:** `/api/recepciones-stock`

### Endpoints:

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/api/recepciones-stock` | index | Listar todas las recepciones |
| GET | `/api/recepciones-stock/{id}` | show | Obtener una recepción |
| POST | `/api/recepciones-stock` | create | Crear una recepción |
| PUT | `/api/recepciones-stock/{id}` | update | Actualizar una recepción |
| DELETE | `/api/recepciones-stock/{id}` | delete | Eliminar una recepción |
| GET | `/api/recepciones-stock/proveedor/{id}` | byProveedor | Recepciones de un proveedor |

### Ejemplo POST (Crear recepción):
```json
{
  "proveedor_id": 1,
  "fecha": "2025-03-11",
  "total_recepcion": "1500.00"
}
```

---

## 9. LineaRecepcionController

**Base URL:** `/api/lineas-recepcion`

### Endpoints:

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/api/lineas-recepcion` | index | Listar todas las líneas |
| GET | `/api/lineas-recepcion/{id}` | show | Obtener una línea |
| POST | `/api/lineas-recepcion` | create | Crear una línea (aumenta stock) |
| PUT | `/api/lineas-recepcion/{id}` | update | Actualizar una línea |
| DELETE | `/api/lineas-recepcion/{id}` | delete | Eliminar una línea (reduce stock) |
| GET | `/api/lineas-recepcion/recepcion/{id}` | byRecepcion | Líneas de una recepción |

### Ejemplo POST (Crear línea):
```json
{
  "recepcion_id": 1,
  "tela_id": 1,
  "cantidad_metros": "50.00",
  "precio_compra": "8.50"
}
```

**Nota:** Al crear una línea, automáticamente se aumenta el stock de la tela.

---

## Gestión Automática de Stock

### Al crear DetallePedido (venta):
- ✅ Verifica que hay stock suficiente
- ✅ Reduce automáticamente el stock de la tela
- ❌ Devuelve error si no hay stock

### Al eliminar DetallePedido:
- ✅ Devuelve el stock a la tela

### Al crear LineaRecepcion (compra):
- ✅ Aumenta automáticamente el stock de la tela

### Al eliminar LineaRecepcion:
- ✅ Reduce el stock de la tela

---

## Probar los Endpoints

### Con curl:

```bash
# Listar usuarios
curl http://localhost:8080/api/usuarios

# Crear usuario
curl -X POST http://localhost:8080/api/usuarios \
  -H "Content-Type: application/json" \
  -d '{"email":"test@test.com","password":"123456","nombre":"Test User"}'

# Obtener usuario
curl http://localhost:8080/api/usuarios/1

# Actualizar usuario
curl -X PUT http://localhost:8080/api/usuarios/1 \
  -H "Content-Type: application/json" \
  -d '{"nombre":"Nuevo Nombre"}'

# Eliminar usuario
curl -X DELETE http://localhost:8080/api/usuarios/1
```

### Con Postman o Insomnia:

1. Importa la colección de endpoints
2. Configura la base URL: `http://localhost:8080`
3. Prueba cada endpoint

---

## Códigos de Respuesta HTTP

- **200 OK** - Operación exitosa (GET, PUT)
- **201 Created** - Recurso creado exitosamente (POST)
- **204 No Content** - Recurso eliminado exitosamente (DELETE)
- **400 Bad Request** - Datos inválidos o stock insuficiente
- **404 Not Found** - Recurso no encontrado

---

## Notas Importantes

1. Todos los controladores devuelven JSON
2. Las fechas se pueden enviar en formato ISO: `2025-03-11` o `2025-03-11T10:30:00`
3. Los precios y cantidades son strings con formato decimal: `"12.99"`
4. Las contraseñas se hashean automáticamente en UsuarioController
5. El stock se gestiona automáticamente en DetallePedido y LineaRecepcion
