#!/bin/bash

echo "🚀 Starting Stockly development environment with Docker..."

# Check if Docker is running
if ! docker info &> /dev/null; then
    echo "❌ Docker is not running"
    echo "Please start Docker and try again"
    exit 1
fi

# Check if services are already running
if docker-compose ps | grep -q "Up"; then
    echo "✅ Services are already running"
    echo "📋 Access the app at:"
    echo "   Local: http://localhost:8000"
    echo "   Network: http://$(hostname -I | awk '{print $1}'):8000"
    echo ""
    echo "💡 To view logs: docker-compose logs -f app"
    echo "💡 To stop: docker-compose down"
    exit 0
fi

# Start services
echo "🔨 Starting Docker services..."
docker-compose up -d postgres redis

# Wait for services to be ready
echo "⏳ Waiting for services to be ready..."
sleep 5

# Start the app with dev command
echo "🚀 Starting Laravel development server..."
docker-compose run --rm --service-ports app php artisan serve --host=0.0.0.0 --port=8000


