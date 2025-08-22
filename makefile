down:
	docker compose -f ./deploy/docker-compose.yml down

up:
	docker compose --env-file ./deploy/.env.example -f ./deploy/docker-compose.yml up --build -d

mongosh:
	docker exec -t mongodb-backoffice mongosh -u admin -p adminpass --authenticationDatabase "admin"
	
seed: 
	docker exec backoffice-backend php bin/hyperf.php seed:database

generate-swagger:
	./app/vendor/bin/openapi --output ./app/storage/swagger/http.json --format json ./app/src/Port/Controller/Swagger