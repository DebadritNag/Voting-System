#!/bin/bash
# Quick setup script for ngrok - for bash/WSL users

echo "🚀 Voter's Club - Ngrok Setup"
echo "=============================="
echo ""

# Check if .env exists
if [ ! -f .env ]; then
    echo "❌ .env file not found"
    exit 1
fi

echo "📝 Please enter your ngrok URL"
echo "   (Example: https://abc123xyz.ngrok.io)"
read -p "Ngrok URL: " NGROK_URL

# Update .env with ngrok URL
if grep -q "NGROK_URL=" .env; then
    # Replace existing NGROK_URL
    sed -i "s|NGROK_URL=.*|NGROK_URL=$NGROK_URL|" .env
else
    # Add NGROK_URL if it doesn't exist
    echo "NGROK_URL=$NGROK_URL" >> .env
fi

echo "✓ Updated NGROK_URL in .env"
echo ""

# Clear caches
echo "🔄 Clearing Laravel caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

echo ""
echo "✅ Setup complete!"
echo ""
echo "📌 Next steps:"
echo "   1. Start Laravel: composer run dev"
echo "   2. Access app via: $NGROK_URL"
echo ""
echo "⚠️  If you restart ngrok, update NGROK_URL and run this script again"
