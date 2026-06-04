#!/bin/bash
# Local development setup for Structured Study Planner

set -e

GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m'

log_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

log_step() {
    echo -e "${BLUE}>>> $1${NC}"
}

log_info "Setting up local development environment"

log_step "Checking Docker installation..."
if ! command -v docker &> /dev/null; then
    echo "Docker is not installed. Please install Docker first."
    exit 1
fi

if ! command -v docker-compose &> /dev/null; then
    echo "Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

log_step "Starting Docker services..."
docker-compose up -d

log_step "Waiting for services to be ready..."
sleep 10

log_info "Services started successfully"
log_info "Application URL: http://localhost"
log_info "MySQL Host: localhost:3306"
log_info "MySQL User: appuser"
log_info "MySQL Password: apppassword"
log_info "Database: study_planner"

log_step "Checking application health..."
if curl -s http://localhost > /dev/null; then
    log_info "Application is responding"
else
    echo "Warning: Application not responding yet, it may still be initializing"
fi

log_info "Development environment is ready!"
echo ""
echo "Useful commands:"
echo "  docker-compose logs -f              # View logs"
echo "  docker-compose exec php-app bash    # Access app container"
echo "  docker-compose exec mysql bash      # Access database container"
echo "  docker-compose down                 # Stop services"
echo "  docker-compose down -v              # Stop services and remove volumes"
