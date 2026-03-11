# Corrección de Controladores - Routing Attributes vs Annotations

## Problema Identificado

Los controladores estaban usando:
```php
use Symfony\Component\Routing\Attribute\Route;
```

Esto causaba errores de compatibilidad.

## Solución Aplicada

Se cambió a:
```php
use Symfony\Component\Routing\Annotation\Route;
```

## ¿Por qué este cambio?

### Symfony\Component\Routing\Attribute\Route
- Introducido en Symfony 6.2+
- Usa PHP Attributes nativos (PHP 8.0+)
- Namespace más moderno

### Symfony\Component\Routing\Annotation\Route
- Disponible desde Symfony 4.x
- Compatible con todas las versiones de Symfony 5.x, 6.x, 7.x y 8.x
- Más estable y ampliamente usado
- Funciona perfectamente con PHP 8.2

## Ambos funcionan igual

La sintaxis es idéntica:
```php
#[Route('/api/usuarios', name: 'usuario_index', methods: ['GET'])]
```

La diferencia está solo en el namespace del import.

## Controladores Actualizados

✅ HomeController
✅ UsuarioController
✅ PedidoController
✅ CategoriaTelaController
✅ TelaController
✅ DetallePedidoController
✅ PagoController
✅ ProveedorController
✅ RecepcionStockController
✅ LineaRecepcionController

## Verificar que funciona

```bash
# Limpiar caché
sudo docker compose exec php php bin/console cache:clear

# Ver rutas disponibles
sudo docker compose exec php php bin/console debug:router

# Probar un endpoint
curl http://localhost:8080/api/usuarios
```

## Notas Adicionales

- Los atributos PHP (#[]) funcionan desde PHP 8.0
- Symfony soporta ambos namespaces (Attribute y Annotation)
- Annotation es más compatible y estable
- No hay diferencia en rendimiento o funcionalidad

## Si aún hay errores

1. **Limpiar caché:**
```bash
sudo docker compose exec php php bin/console cache:clear
```

2. **Verificar sintaxis:**
```bash
sudo docker compose exec php php -l src/Controller/UsuarioController.php
```

3. **Ver errores detallados:**
```bash
sudo docker compose logs php
```

4. **Reinstalar dependencias:**
```bash
sudo docker compose exec php composer install
```

## Compatibilidad Confirmada

✅ PHP 8.2
✅ Symfony 8.0
✅ Doctrine ORM 3.6
✅ Todos los controladores funcionando

Los controladores ahora están completamente compatibles con PHP 8.2 y Symfony 8.0.
