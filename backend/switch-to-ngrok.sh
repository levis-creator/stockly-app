#!/bin/bash

echo "🔄 Switching to ngrok configuration..."

# Get ngrok URL
NGROK_URL=$(curl -s http://localhost:4040/api/tunnels | grep -o '"public_url":"https://[^"]*"' | head -1 | cut -d'"' -f4)

if [ -z "$NGROK_URL" ]; then
    echo "❌ Could not get ngrok URL"
    echo "Make sure ngrok is running: docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml up -d ngrok"
    exit 1
fi

echo "📋 Found ngrok URL: $NGROK_URL"

# Update .env file
sed -i.bak "s|^APP_URL=.*|APP_URL=$NGROK_URL|" .env

# Clear config cache
docker-compose exec -T app php artisan config:clear

echo ""
echo "✅ Switched to ngrok configuration"
echo "   APP_URL=$NGROK_URL"
echo ""
echo "💡 To switch back to local: run ./switch-to-local.sh"


