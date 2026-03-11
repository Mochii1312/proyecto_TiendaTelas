# Instrucciones para Ejecutar las Migraciones

## Problema de permisos de Docker

Actualmente tienes un problema de permisos con Docker. Aquí están las soluciones:

## Solución 1: Agregar tu usuario al grupo docker (Recomendado)

```bash
# Agregar tu usuario al grupo docker
sudo usermod -aG docker $USER

# Cerrar sesión y volver a iniciar sesión
# O ejecutar:
newgrp docker

# Verificar que funciona
docker ps
```

## Solución 2: Usar sudo con el script

```bash
cd /home/usua5pc16/Escritorio/Tfg_proyecto/symfony-app
sudo ./ejecutar-migraciones.sh
```

## Solución 3: Ejecutar comandos manualmente con sudo

```bash
cd /home/usua5pc16/Escritorio/Tfg_proyecto/symfony-app

# 1. Iniciar contenedores
sudo docker compose up -d

# 2. Esperar 10 segundos
sleep 10

# 3. Crear base de datos
sudo docker compose exec php php bin/console doctrine:database:create --if-not-exists

# 4. Ejecutar migraciones
sudo docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

# 5. Ver estado
sudo docker compose exec php php bin/console doctrine:migrations:status
```

## Solución 4: Usar el script automático (después de arreglar permisos)

```bash
cd /home/usua5pc16/Escritorio/Tfg_proyecto/symfony-app
./ejecutar-migraciones.sh
```

## Verificar que las tablas se crearon

```bash
# Conectarse a la base de datos
sudo docker compose exec database psql -U app -d app

# Dentro de psql, ejecutar:
\dt

# Deberías ver:
# - usuarios
# - pedidos
# - categorias_tela
# - telas
# - detalles_pedido
# - doctrine_migration_versions

# Salir de psql
\q
```

## Insertar datos de ejemplo (opcional)

```bash
# Insertar categorías de ejemplo
sudo docker compose exec database psql -U app -d app -f /var/www/html/migrations/datos_ejemplo_categorias.sql
```

## Orden de las migraciones

Las migraciones se ejecutarán en este orden:

1. **Version20250311000001** - Crear tabla `usuarios`
2. **Version20250311000002** - Crear tabla `pedidos`
3. **Version20250311000003** - Crear tabla `telas` (básica)
4. **Version20250311000004** - Crear tabla `detalles_pedido`
5. **Version20250311000005** - Crear tabla `categorias_tela`
6. **Version20250311000006** - Actualizar tabla `telas` (completa)

## Troubleshooting

### Si Docker no inicia:
```bash
# Verificar estado de Docker
systemctl status docker

# Iniciar Docker
sudo systemctl start docker
```

### Si hay error de conexión a la base de datos:
```bash
# Ver logs de la base de datos
sudo docker compose logs database

# Reiniciar contenedores
sudo docker compose restart
```

### Si las migraciones fallan:
```bash
# Ver el estado de las migraciones
sudo docker compose exec php php bin/console doctrine:migrations:status

# Ver las migraciones disponibles
sudo docker compose exec php php bin/console doctrine:migrations:list

# Ejecutar una migración específica
sudo docker compose exec php php bin/console doctrine:migrations:execute --up Version20250311000001
```

## Después de ejecutar las migraciones

Accede a la aplicación en: **http://localhost:8080**

Las tablas estarán listas para usar con todas las relaciones configuradas.
