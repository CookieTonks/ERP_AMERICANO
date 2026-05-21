# ── ERP Americano — Comandos Docker ──────────────────────────────────────────

# Levantar (backend: app + nginx + mysql)
up:
	docker compose up -d

# Levantar con Vite en caliente
dev:
	docker compose --profile dev up -d

# Detener todo
down:
	docker compose --profile dev down

# Ver logs en vivo
logs:
	docker compose logs -f

# Entrar al contenedor PHP
bash:
	docker compose exec app bash

# ── Artisan ───────────────────────────────────────────────────────────────────

migrate:
	docker compose exec app php artisan migrate

seed:
	docker compose exec app php artisan migrate --seed

fresh:
	docker compose exec app php artisan migrate:fresh --seed

cache:
	docker compose exec app php artisan config:clear
	docker compose exec app php artisan cache:clear
	docker compose exec app php artisan view:clear

artisan:
	docker compose exec app php artisan $(cmd)

# ── Primera instalación ───────────────────────────────────────────────────────

install:
	docker compose up -d --build
	docker compose exec app composer install
	docker compose exec app php artisan key:generate
	docker compose exec app php artisan storage:link
	docker compose exec app php artisan migrate --seed
	npm install
	@echo ""
	@echo "✅  Listo. Abre http://localhost:8000"
	@echo "   Admin: admin@equipo.com / password"
