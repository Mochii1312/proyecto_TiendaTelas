#!/bin/bash

echo "🔄 Reconstruyendo contenedores con PHP 8.2..."
echo ""

# Detener contenedores
echo "⏹️  Deteniendo contenedores..."
sudo docker compose down

# Reconstruir imagen PHP
echo "🔨 Reconstruyendo imagen PHP..."
sudo docker compose build --no-cache php

# Iniciar contenedores
echo "🚀 Iniciando contenedores..."
sudo docker compose up -d

# Esperar a que estén listos
echo "⏳ Esperando que los servicios estén listos..."
sleep 10

# Verificar versión de PHP
echo ""
echo "✅ Verificando versión de PHP:"
sudo docker compose exec php php -v

echo ""
echo "📦 Instalando dependencias de Composer..."
sudo docker compose exec php composer install

echo ""
echo "🗄️  Creando base de datos..."
sudo docker compose exec php php bin/console doctrine:database:create --if-not-exists

echo ""
echo "🔄 Ejecutando migraciones..."
sudo docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

echo ""
echo "✅ ¡Todo listo!"
echo ""
echo "Versiones instaladas:"
sudo docker compose exec php php -v | head -n 1
sudo docker compose exec php php bin/console --version
echo ""
echo "Accede a la aplicación en: http://localhost:8080"
