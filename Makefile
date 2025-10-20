.PHONY: artisan init up down bash

APP_CONTAINER=app

init:
	@cp .env.example .env && \
	cp .env.example .env.testing \
	docker-compose up -d \
	docker exec -it $(APP_CONTAINER) php artisan migrate \
	docker exec -it $(APP_CONTAINER) php artisan db:seed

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
