EXEC_APP    = docker compose exec -T app
EXEC_APP_IT = docker compose exec app

# Docker

build:
	docker compose build --progress plain

up:
	docker compose up -d

down:
	docker compose down

restart: down up

setup:
	@test -f .env || cp .env.example .env
	docker compose up -d --wait
	$(EXEC_APP) composer install --optimize-autoloader
	$(EXEC_APP) php artisan key:generate --force
	$(EXEC_APP) php artisan migrate:fresh --force --seed
	$(EXEC_APP) php artisan l5-swagger:generate
	docker compose run --rm node
	@echo "\nГотово: http://localhost:$${APP_PORT:-8080}\n"

install:
	$(EXEC_APP) composer install --optimize-autoloader

# App

migrate:
	$(EXEC_APP) php artisan migrate --force

fresh:
	$(EXEC_APP) php artisan migrate:fresh --force --seed

seed:
	$(EXEC_APP) php artisan db:seed --force

analyze:
	$(EXEC_APP) php artisan analysis:run

swagger:
	$(EXEC_APP) php artisan l5-swagger:generate

optimize:
	$(EXEC_APP) php artisan optimize:clear

tinker:
	$(EXEC_APP_IT) php artisan tinker

exec:
	$(EXEC_APP_IT) sh

logs:
	docker compose logs -f app

# Frontend

front-build:
	docker compose run --rm node

front-install:
	npm ci

front-dev:
	npm run dev

# Quality

test:
	$(EXEC_APP) php artisan test

pint:
	$(EXEC_APP) ./vendor/bin/pint

pint-test:
	$(EXEC_APP) ./vendor/bin/pint --test

stan:
	$(EXEC_APP) ./vendor/bin/phpstan analyse --memory-limit=512M

check: pint-test stan test

.PHONY: build up down restart setup install \
        migrate fresh seed analyze swagger optimize tinker exec logs \
        front-build front-install front-dev \
        test pint pint-test stan check
