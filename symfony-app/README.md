# Proyecto Symfony

Aplicación Symfony lista para desarrollo con Docker.

## Requisitos

- Docker
- Docker Compose

## Inicio rápido con Docker

### 1. Iniciar los contenedores:

```bash
./docker-start.sh
```

O manualmente:

```bash
docker compose up -d
docker compose exec php composer install
docker compose exec php php bin/console doctrine:database:create
```

### 2. Acceder a la aplicación:

- **Aplicación**: http://localhost:8080
- **Base de datos**: localhost:5432
  - Usuario: app
  - Password: !ChangeMe!
  - Base de datos: app

## Comandos Docker útiles

### Gestión de contenedores:
```bash
docker compose up -d              # Iniciar contenedores
docker compose down               # Detener contenedores
docker compose ps                 # Ver estado de contenedores
docker compose logs -f            # Ver logs en tiempo real
docker compose logs -f php        # Ver logs solo de PHP
```

### Ejecutar comandos Symfony:
```bash
docker compose exec php php bin/console [comando]
```

Ejemplos:
```bash
docker compose exec php php bin/console make:controller
docker compose exec php php bin/console make:entity
docker compose exec php php bin/console doctrine:migrations:migrate
docker compose exec php php bin/console cache:clear
```

### Acceder al contenedor:
```bash
docker compose exec php sh
```

### Instalar dependencias:
```bash
docker compose exec php composer install
docker compose exec php composer require [paquete]
```

## Desarrollo sin Docker

### Requisitos:
- PHP 8.2 o superior
- Composer
- Symfony CLI (opcional)

### Instalación:
```bash
composer install
```

### Iniciar servidor:
```bash
symfony server:start
# o
php -S localhost:8000 -t public/
```

## Comandos útiles

### Crear un controlador:
```bash
php bin/console make:controller NombreController
```

### Crear una entidad:
```bash
php bin/console make:entity NombreEntidad
```

### Crear y ejecutar migraciones:
```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

### Crear un formulario:
```bash
php bin/console make:form
```

### Limpiar caché:
```bash
php bin/console cache:clear
```

### Ver todas las rutas:
```bash
php bin/console debug:router
```

## Estructura del proyecto

- `src/` - Código fuente (Controllers, Entities, Services)
- `templates/` - Plantillas Twig
- `config/` - Archivos de configuración
- `public/` - Archivos públicos (index.php, assets)
- `var/` - Archivos temporales (cache, logs)
- `tests/` - Tests unitarios y funcionales

## Paquetes instalados

- Doctrine ORM - Base de datos
- Twig - Motor de plantillas
- Security Bundle - Autenticación y autorización
- Form - Manejo de formularios
- Validator - Validación de datos
- Mailer - Envío de emails
- Messenger - Mensajería asíncrona
- Maker Bundle - Generación de código
- PHPUnit - Testing
- Web Profiler - Debugging

## Documentación

- [Symfony Documentation](https://symfony.com/doc/current/index.html)
- [Doctrine Documentation](https://www.doctrine-project.org/projects/doctrine-orm/en/current/index.html)
- [Twig Documentation](https://twig.symfony.com/doc/)
