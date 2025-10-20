.PHONY: artisan init up down bash

APP_CONTAINER=app

init:
	@cp .env.example .env && \
	docker-compose up -d && \
	docker exec -it $(APP_CONTAINER) composer install && \
	docker exec -it $(APP_CONTAINER) php artisan key:generate && \
	cp .env .env.testing && \
	docker exec -it $(APP_CONTAINER) php artisan migrate

up:
	@docker-compose up -d

down:
	@docker-compose down

artisan:
	@docker exec -it $(APP_CONTAINER) php artisan $(filter-out $@,$(MAKECMDGOALS))

bash:
	@docker exec -it $(APP_CONTAINER) bash


%:
	@:
