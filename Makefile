tests:
	symfony console doctrine:database:drop --force --if-exists --env=test
	symfony console doctrine:database:create --if-not-exists --env=test
	symfony console doctrine:migrations:migrate -n --env=test
	symfony php bin/phpunit
.PHONY: tests
