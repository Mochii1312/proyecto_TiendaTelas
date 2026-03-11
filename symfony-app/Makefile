.PHONY: help start stop restart build logs shell composer console db-create db-migrate

help: ## Mostrar ayuda
	@echo "Comandos disponibles:"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

start: ## Iniciar contenedores
	docker compose up -d

stop: ## Detener contenedores
	docker compose down

restart: ## Reiniciar contenedores
	docker compose restart

build: ## Construir imágenes
	docker compose build

logs: ## Ver logs
	docker compose logs -f

shell: ## Acceder al contenedor PHP
	docker compose exec php sh

composer: ## Instalar dependencias
	docker compose exec php composer install

console: ## Ejecutar comando Symfony (uso: make console CMD="make:controller")
	docker compose exec php php bin/console $(CMD)

db-create: ## Crear base de datos
	docker compose exec php php bin/console doctrine:database:create --if-not-exists

db-migrate: ## Ejecutar migraciones
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

setup: start composer db-create ## Configuración inicial completa
	@echo "✅ Proyecto configurado. Accede a http://localhost:8080"
