#!/bin/bash

echo "🐳 Setting up Stockly backend with Docker..."

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "❌ Docker is not installed or not in PATH"
    echo "Please install Docker and try again"
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null && ! docker compose version &> /dev/null; then
    echo "❌ Docker Compose is not installed or not in PATH"
    echo "Please install Docker Compose and try again"
    exit 1
fi

echo "✅ Docker is available"

# Copy .env file if it doesn't exist
if [ ! -f ".env" ]; then
    echo "📋 Creating .env file from .env.example..."
    if [ -f ".env.docker.example" ]; then
        cp .env.docker.example .env
    elif [ -f ".env.example" ]; then
        cp .env.example .env
        # Update database host to use Docker service name
        sed -i 's/DB_HOST=127.0.0.1/DB_HOST=postgres/' .env
        sed -i 's/DB_CONNECTION=sqlite/# DB_CONNECTION=sqlite/' .env
        sed -i 's/# DB_CONNECTION=pgsql/DB_CONNECTION=pgsql/' .env
    else
        echo "❌ No .env.example file found"
        exit 1
    fi
    echo "✅ .env file created"
else
    echo "✅ .env file already exists"
fi

# Build Docker images
echo "🔨 Building Docker images..."
docker-compose build

# Start services
echo "🚀 Starting Docker services..."
docker-compose up -d

# Wait for PostgreSQL to be ready
echo "⏳ Waiting for PostgreSQL to be ready..."
sleep 10

# Generate application key if not set
if ! grep -q "APP_KEY=base64:" .env; then
    echo "🔑 Generating application key..."
    docker-compose exec -T app php artisan key:generate
else
    echo "✅ Application key already set"
fi

# Run migrations
echo "🗄️ Running database migrations..."
docker-compose exec -T app php artisan migrate --force

# Check if this is the first run (no users or permissions exist)
echo "🔍 Checking if database needs seeding..."
NEEDS_SEED=$(docker-compose exec -T app php artisan tinker --execute="echo (DB::table('users')->count() == 0 || DB::table('permissions')->count() == 0) ? 'true' : 'false';" 2>&1 | grep -E 'true|false' | head -1)

if [ "$NEEDS_SEED" = "true" ]; then
    echo "🌱 First run detected - Running database seeders..."
    docker-compose exec -T app php artisan db:seed
    echo "✅ Seeders completed successfully!"
else
    echo "✅ Database already seeded - Skipping seeders"
    echo "💡 To re-seed, run: docker-compose exec app php artisan db:seed"
fi

# Create storage symlink
echo "🔗 Creating storage symlink..."
docker-compose exec -T app php artisan storage:link

# Set permissions
echo "🔐 Setting permissions..."
docker-compose exec -T app chown -R www-data:www-data /var/www/html/storage
docker-compose exec -T app chmod -R 755 /var/www/html/storage
docker-compose exec -T app chmod -R 755 /var/www/html/bootstrap/cache

# Clear caches
echo "🧹 Clearing caches..."
docker-compose exec -T app php artisan config:clear
docker-compose exec -T app php artisan route:clear
docker-compose exec -T app php artisan view:clear
docker-compose exec -T app php artisan cache:clear

echo ""
echo "🎉 Setup complete! Your Stockly backend is running in Docker."
echo ""
echo "📋 Access Information:"
echo "   Local: http://localhost:8000"
echo "   Network: http://$(hostname -I | awk '{print $1}'):8000"
echo ""
echo "🔐 Default admin credentials:"
echo "   Email: admin@example.com"
echo "   Password: SuperSecure123"
echo ""
echo "📱 API Base URL: http://localhost:8000/api/v1/"
echo "🎛️ Admin Panel: http://localhost:8000/admin"
echo ""
echo "💡 Useful commands:"
echo "   View logs: docker-compose logs -f"
echo "   Stop services: docker-compose down"
echo "   Restart services: docker-compose restart"


