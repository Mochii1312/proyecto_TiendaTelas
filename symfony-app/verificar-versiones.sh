#!/bin/bash

echo "🔍 Verificación de Versiones del Proyecto"
echo "=========================================="
echo ""

# Verificar si Docker está corriendo
if ! docker ps &> /dev/null; then
    echo "❌ Docker no está corriendo"
    echo "Inicia Docker y vuelve a intentar"
    exit 1
fi

echo "✅ Docker está corriendo"
echo ""

# Verificar contenedores
echo "📦 Estado de contenedores:"
sudo docker compose ps
echo ""

# Verificar PHP
echo "🐘 Versión de PHP:"
sudo docker compose exec php php -v
echo ""

# Verificar extensiones PHP
echo "🔌 Extensiones PHP instaladas:"
sudo docker compose exec php php -m | grep -E "pdo|pgsql|intl|opcache|zip"
echo ""

# Verificar Symfony
echo "🎵 Versión de Symfony:"
sudo docker compose exec php php bin/console --version
echo ""

# Verificar Composer
echo "📦 Versión de Composer:"
sudo docker compose exec php composer --version
echo ""

# Verificar Doctrine
echo "🗄️  Versión de Doctrine:"
sudo docker compose exec php php bin/console doctrine:version
echo ""

# Verificar PostgreSQL
echo "🐘 Versión de PostgreSQL:"
sudo docker compose exec database psql --version
echo ""

# Verificar dependencias de Composer
echo "📚 Paquetes principales instalados:"
sudo docker compose exec php composer show | grep -E "symfony/framework-bundle|doctrine/orm|phpunit/phpunit"
echo ""

# Verificar migraciones
echo "🔄 Estado de migraciones:"
sudo docker compose exec php php bin/console doctrine:migrations:status
echo ""

echo "✅ Verificación completada"
