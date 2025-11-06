#!/bin/bash

echo "🚀 Starting Stockly with ngrok for cross-network access..."

# Check if ngrok.yml exists
if [ ! -f "ngrok.yml" ]; then
    echo "❌ ngrok.yml not found"
    echo "Please create ngrok.yml with your ngrok authtoken"
    echo "See ngrok-setup.md for instructions"
    exit 1
fi

# Check if ngrok authtoken is set
if grep -q "YOUR_NGROK_AUTH_TOKEN_HERE" ngrok.yml; then
    echo "❌ Please set your ngrok authtoken in ngrok.yml"
    echo "Get your token from: https://dashboard.ngrok.com/get-started/your-authtoken"
    exit 1
fi

# Start Docker services
echo "🔨 Starting Docker services..."
docker-compose up -d

# Wait for app to be ready
echo "⏳ Waiting for app to be ready..."
sleep 5

# Start ngrok
echo "🌐 Starting ngrok tunnel..."
docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml up -d ngrok

# Wait for ngrok to start
sleep 3

echo ""
echo "✅ Setup complete!"
echo ""
echo "📋 Access Information:"
echo "   Local: http://localhost:8000"
echo "   ngrok Web Interface: http://localhost:4040"
echo ""
echo "💡 To get your ngrok public URL:"
echo "   1. Open http://localhost:4040 in your browser"
echo "   2. Copy the 'Forwarding' URL (e.g., https://abc123.ngrok.io)"
echo "   3. Update your Flutter app .env.dev with: API_BASE_URL=https://abc123.ngrok.io"
echo ""
echo "💡 To view ngrok logs:"
echo "   docker-compose -f docker-compose.yml -f docker-compose.ngrok.yml logs -f ngrok"



