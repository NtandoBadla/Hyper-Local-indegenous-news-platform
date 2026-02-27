#!/bin/bash

# Hyper-Local Indigenous News Platform - Setup Script
# This script sets up the development environment

set -e

echo "=========================================="
echo "Indigenous News Platform - Setup"
echo "=========================================="
echo ""

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "❌ Docker is not installed. Please install Docker first."
    exit 1
fi

if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

echo "✅ Docker and Docker Compose are installed"
echo ""

# Start Docker services
echo "🚀 Starting Docker services..."
docker-compose up -d

echo "⏳ Waiting for services to be ready..."
sleep 10

# Backend setup
echo ""
echo "📦 Setting up Laravel backend..."
docker exec indigenous_news_backend composer install
docker exec indigenous_news_backend cp .env.example .env
docker exec indigenous_news_backend php artisan key:generate
docker exec indigenous_news_backend php artisan jwt:secret
docker exec indigenous_news_backend php artisan migrate --seed
docker exec indigenous_news_backend php artisan storage:link

echo "✅ Backend setup complete"

# Frontend setup
echo ""
echo "📦 Setting up React frontend..."
cd apps/frontend
if [ ! -d "node_modules" ]; then
    npm install
fi
cd ../..

echo "✅ Frontend setup complete"

# AI Service setup
echo ""
echo "📦 Setting up AI service..."
cd apps/ai-service
if [ ! -d "venv" ]; then
    python3 -m venv venv
fi
source venv/bin/activate
pip install -r requirements.txt
deactivate
cd ../..

echo "✅ AI service setup complete"

echo ""
echo "=========================================="
echo "✅ Setup Complete!"
echo "=========================================="
echo ""
echo "Access the application:"
echo "  Frontend:    http://localhost:3000"
echo "  Backend API: http://localhost:8000/api"
echo "  AI Service:  http://localhost:8001"
echo ""
echo "Default credentials:"
echo "  Admin:   admin@indigenousnews.co.za / admin123"
echo "  Editor:  thandi.editor@indigenousnews.co.za / password123"
echo "  Citizen: zanele@example.com / password123"
echo ""
echo "To start development:"
echo "  Frontend: cd apps/frontend && npm start"
echo "  Backend:  cd apps/backend && php artisan serve"
echo "  AI:       cd apps/ai-service && uvicorn main:app --reload"
echo ""
echo "To stop services:"
echo "  docker-compose down"
echo ""
