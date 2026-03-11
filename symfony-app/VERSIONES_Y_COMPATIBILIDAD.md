# Versiones y Compatibilidad del Proyecto

## Versiones Actuales

### PHP
- **Versión requerida:** PHP 8.2 o superior
- **Versión recomendada:** PHP 8.2 (LTS - Long Term Support)
- **Versión en Docker:** PHP 8.2-fpm-alpine

### Symfony
- **Versión:** Symfony 8.0.*
- **Estado:** Versión estable actual
- **Soporte:** Hasta noviembre 2025 (mantenimiento)
- **Soporte LTS:** Hasta noviembre 2027 (seguridad)

### Doctrine ORM
- **Versión:** 3.6
- **Estado:** Versión estable actual

### Base de Datos
- **PostgreSQL:** 16-alpine
- **Estado:** Versión estable actual

## ¿Por qué PHP 8.2?

### Ventajas de PHP 8.2:
1. ✅ **LTS (Long Term Support)** - Soporte hasta diciembre 2025
2. ✅ **Estabilidad probada** - Ampliamente usado en producción
3. ✅ **Compatible con Symfony 8.0**
4. ✅ **Mejor rendimiento** que versiones anteriores
5. ✅ **Características modernas:**
   - Readonly classes
   - Disjunctive Normal Form (DNF) Types
   - Null, false, and true como tipos standalone
   - Constantes en traits
   - Deprecación de propiedades dinámicas

### PHP 8.4 vs PHP 8.2:
- **PHP 8.4** es muy reciente (lanzado en noviembre 2024)
- Puede tener problemas de compatibilidad con algunas librerías
- Aún no está ampliamente adoptado en producción
- **PHP 8.2** es más estable y probado

## Ciclo de Vida de PHP

| Versión | Lanzamiento | Soporte Activo | Soporte Seguridad | Estado |
|---------|-------------|----------------|-------------------|--------|
| PHP 8.1 | Nov 2021 | Hasta Nov 2023 | Hasta Nov 2025 | ⚠️ Solo seguridad |
| PHP 8.2 | Dic 2022 | Hasta Dic 2024 | Hasta Dic 2025 | ✅ Recomendado |
| PHP 8.3 | Nov 2023 | Hasta Nov 2025 | Hasta Nov 2027 | ✅ Actual |
| PHP 8.4 | Nov 2024 | Hasta Nov 2026 | Hasta Nov 2028 | 🆕 Muy nuevo |

## Compatibilidad de Symfony

### Symfony 8.0 (Actual)
- **PHP mínimo:** 8.2
- **PHP recomendado:** 8.2 o 8.3
- **Soporte:** Hasta noviembre 2025
- **Soporte LTS:** Hasta noviembre 2027

### Características de Symfony 8.0:
- Atributos PHP nativos para routing y configuración
- Mejoras en rendimiento
- Nuevos componentes y mejoras
- Deprecaciones de código antiguo

## Dependencias Principales

### Instaladas en el Proyecto:

```json
{
  "php": ">=8.2",
  "symfony/framework-bundle": "8.0.*",
  "doctrine/orm": "^3.6",
  "doctrine/doctrine-bundle": "^3.2",
  "symfony/security-bundle": "8.0.*",
  "symfony/maker-bundle": "^1.66",
  "phpunit/phpunit": "^13.0"
}
```

## Extensiones PHP Requeridas

Las siguientes extensiones están instaladas en el contenedor Docker:

- ✅ **pdo** - PHP Data Objects
- ✅ **pdo_pgsql** - PostgreSQL driver
- ✅ **intl** - Internacionalización
- ✅ **opcache** - Caché de código
- ✅ **zip** - Compresión ZIP
- ✅ **ctype** - Verificación de tipos de caracteres
- ✅ **iconv** - Conversión de caracteres

## Verificar Versiones

### En Docker:
```bash
# Verificar versión de PHP
sudo docker compose exec php php -v

# Verificar extensiones instaladas
sudo docker compose exec php php -m

# Verificar versión de Symfony
sudo docker compose exec php php bin/console --version

# Verificar versión de Composer
sudo docker compose exec php composer --version
```

### Salida esperada:
```
PHP 8.2.x (cli)
Symfony 8.0.x
Composer version 2.x
```

## Actualizar Versiones

### Si necesitas actualizar PHP:

1. **Editar Dockerfile:**
```dockerfile
FROM php:8.3-fpm-alpine  # Cambiar versión
```

2. **Editar composer.json:**
```json
"require": {
    "php": ">=8.3"
}
```

3. **Reconstruir contenedores:**
```bash
sudo docker compose down
sudo docker compose build --no-cache php
sudo docker compose up -d
```

### Si necesitas actualizar Symfony:

```bash
# Ver versiones disponibles
sudo docker compose exec php composer show symfony/framework-bundle

# Actualizar a versión específica
sudo docker compose exec php composer require symfony/framework-bundle:^8.1

# Actualizar todas las dependencias
sudo docker compose exec php composer update
```

## Recomendaciones de Producción

### Para Producción:
1. ✅ Usar **PHP 8.2** (estable y probado)
2. ✅ Mantener **Symfony 8.0** actualizado con parches de seguridad
3. ✅ Usar **PostgreSQL 16** o superior
4. ✅ Habilitar **OPcache** en producción
5. ✅ Configurar **memory_limit** apropiado (256M o más)
6. ✅ Usar **composer install --no-dev --optimize-autoloader**

### Configuración PHP Recomendada (producción):
```ini
memory_limit = 256M
max_execution_time = 30
opcache.enable = 1
opcache.memory_consumption = 128
opcache.interned_strings_buffer = 8
opcache.max_accelerated_files = 10000
opcache.validate_timestamps = 0
```

## Migración Futura

### Cuando migrar a PHP 8.3:
- ✅ Cuando todas las dependencias sean compatibles
- ✅ Después de probar en entorno de desarrollo
- ✅ Cuando PHP 8.2 esté cerca del fin de soporte (2025)

### Cuando migrar a Symfony 8.1+:
- ✅ Cuando se lance (aproximadamente noviembre 2025)
- ✅ Revisar changelog de cambios importantes
- ✅ Probar en desarrollo antes de producción

## Problemas Comunes y Soluciones

### Error: "requires php >=8.4"
**Solución:** Ya corregido. Ahora usa PHP 8.2

### Error: Extensión no encontrada
**Solución:** Reconstruir imagen Docker:
```bash
sudo docker compose build --no-cache php
```

### Error: Composer out of memory
**Solución:** Aumentar memory_limit:
```bash
sudo docker compose exec php php -d memory_limit=-1 /usr/bin/composer install
```

## Recursos

- [PHP Supported Versions](https://www.php.net/supported-versions.php)
- [Symfony Releases](https://symfony.com/releases)
- [Doctrine ORM](https://www.doctrine-project.org/)
- [PostgreSQL Versioning](https://www.postgresql.org/support/versioning/)

## Resumen

✅ **PHP 8.2** - Versión estable y recomendada
✅ **Symfony 8.0** - Versión actual con LTS
✅ **Doctrine 3.6** - ORM moderno y eficiente
✅ **PostgreSQL 16** - Base de datos robusta
✅ **Todas las dependencias actualizadas y compatibles**

El proyecto está configurado con versiones estables y probadas, listas para desarrollo y producción.
