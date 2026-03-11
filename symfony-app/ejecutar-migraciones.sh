#!/bin/bash

echo "🚀 Script de ejecución de migraciones"
echo "======================================"
echo ""

# Verificar si Docker está corriendo
if ! docker ps &> /dev/null; then
    echo "❌ Error: Docker no está corriendo o no tienes permisos."
    echo ""
    echo "Soluciones:"
    echo "1. Inicia Docker Desktop si lo tienes instalado"
    echo "2. Agrega tu usuario al grupo docker: sudo usermod -aG docker $USER"
    echo "3. Reinicia la sesión después de agregar al grupo"
    echo ""
    exit 1
fi

echo "✅ Docker está corriendo"
echo ""

# Iniciar contenedores
echo "📦 Iniciando contenedores..."
docker compose up -d

if [ $? -ne 0 ]; then
    echo "❌ Error al iniciar contenedores"
    exit 1
fi

echo "✅ Contenedores iniciados"
echo ""

# Esperar a que la base de datos esté lista
echo "⏳ Esperando que la base de datos esté lista..."
sleep 10

# Crear la base de datos si no existe
echo "🗄️  Creando base de datos..."
docker compose exec php php bin/console doctrine:database:create --if-not-exists

if [ $? -ne 0 ]; then
    echo "⚠️  La base de datos ya existe o hubo un error"
fi

echo ""

# Ejecutar migraciones
echo "🔄 Ejecutando migraciones..."
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

if [ $? -ne 0 ]; then
    echo "❌ Error al ejecutar migraciones"
    exit 1
fi

echo ""
echo "✅ ¡Migraciones ejecutadas exitosamente!"
echo ""

# Mostrar estado de las migraciones
echo "📊 Estado de las migraciones:"
docker compose exec php php bin/console doctrine:migrations:status

echo ""
echo "🎉 ¡Todo listo!"
echo ""
echo "Tablas creadas:"
echo "  ✓ usuarios"
echo "  ✓ pedidos"
echo "  ✓ categorias_tela"
echo "  ✓ telas"
echo "  ✓ detalles_pedido"
echo ""
echo "Accede a la aplicación en: http://localhost:8080"
