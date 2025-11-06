#!/bin/bash

echo "🔄 Switching to local configuration..."

# Update .env file
sed -i.bak "s|^APP_URL=.*|APP_URL=http://localhost:8000|" .env

# Clear config cache
docker-compose exec -T app php artisan config:clear

echo ""
echo "✅ Switched to local configuration"
echo "   APP_URL=http://localhost:8000"
echo ""
echo "💡 To switch to ngrok: run ./switch-to-ngrok.sh"


