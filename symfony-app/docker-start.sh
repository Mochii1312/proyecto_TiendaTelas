#!/bin/bash

echo "🐳 Iniciando contenedores Docker..."
docker compose up -d

echo "⏳ Esperando que los servicios estén listos..."
sleep 5

echo "📦 Instalando dependencias..."
docker compose exec php composer install

echo "🗄️ Creando base de datos..."
docker compose exec php php bin/console doctrine:database:create --if-not-exists

echo "✅ ¡Listo! Accede a http://localhost:8080"
echo ""
echo "Comandos útiles:"
echo "  docker compose logs -f          # Ver logs"
echo "  docker compose exec php bash    # Acceder al contenedor PHP"
echo "  docker compose down             # Detener contenedores"
