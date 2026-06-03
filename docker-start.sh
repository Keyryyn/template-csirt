#!/bin/bash

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${BLUE}=== Template CSIRT Docker Setup ===${NC}\n"

# Copy .env.docker to .env if .env doesn't exist
if [ ! -f .env ]; then
    echo -e "${YELLOW}Copying .env.docker to .env${NC}"
    cp .env.docker .env
fi

# Generate APP_KEY if not already set
if ! grep -q "APP_KEY=base64:" .env; then
    echo -e "${YELLOW}Generating APP_KEY...${NC}"
    docker compose run --rm app php artisan key:generate
fi

# Build and start containers
echo -e "${BLUE}Building Docker images...${NC}"
docker compose build

echo -e "${BLUE}Starting containers...${NC}"
docker compose up -d

# Wait for services to be ready
echo -e "${YELLOW}Waiting for services to be ready...${NC}"
sleep 10

# Run migrations
echo -e "${BLUE}Running database migrations...${NC}"
docker compose exec -T app php artisan migrate --force

# Run seeders (if any)
echo -e "${BLUE}Running database seeders...${NC}"
docker compose exec -T app php artisan db:seed

echo -e "${GREEN}=== Setup Complete ===${NC}"
echo -e "${GREEN}Application URL: http://localhost${NC}"
echo -e "${GREEN}Database: mysql://csirt_user:csirt_password@localhost:3306/template_csirt${NC}\n"

echo -e "${YELLOW}Useful Commands:${NC}"
echo "docker compose ps                          - Show running containers"
echo "docker compose logs -f app                 - View app logs"
echo "docker compose exec app php artisan tinker - Laravel Tinker"
echo "docker compose down                        - Stop and remove containers"
