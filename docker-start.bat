@echo off
REM Colors setup for Windows doesn't work the same way, using simple text output

echo.
echo === Template CSIRT Docker Setup ===
echo.

REM Copy .env.docker to .env if .env doesn't exist
if not exist .env (
    echo Copying .env.docker to .env
    copy .env.docker .env
)

REM Build and start containers
echo Building Docker images...
docker compose build

echo Starting containers...
docker compose up -d

REM Wait for services to be ready
echo Waiting for services to be ready...
timeout /t 10 /nobreak

REM Run migrations
echo Running database migrations...
docker compose exec -T app php artisan migrate --force

REM Run seeders
echo Running database seeders...
docker compose exec -T app php artisan db:seed

echo.
echo === Setup Complete ===
echo Application URL: http://localhost
echo Database: mysql://csirt_user:csirt_password@localhost:3306/template_csirt
echo.
echo Useful Commands:
echo docker compose ps                          - Show running containers
echo docker compose logs -f app                 - View app logs
echo docker compose exec app php artisan tinker - Laravel Tinker
echo docker compose down                        - Stop and remove containers
