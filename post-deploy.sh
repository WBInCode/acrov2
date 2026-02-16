#!/bin/bash
# Post-deployment script for LH.pl
# Run this on the server after uploading files (via cPanel Terminal or SSH)

echo "================================================="
echo "  Acroclinic - Post-Deployment Setup"
echo "================================================="
echo ""

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    echo "❌ Error: artisan not found. Are you in the project directory?"
    exit 1
fi

# Navigate to project root (adjust path for your LH.pl setup)
# Uncomment and modify if needed:
# cd /home/USERNAME/domains/acroclinic.pl/public_html

echo "📋 Current directory: $(pwd)"
echo ""

# Step 1: Check .env file
if [ ! -f ".env" ]; then
    echo "⚠️  .env file not found!"
    echo "   Please copy .env.production to .env and fill in database credentials"
    exit 1
fi

echo "✓ .env file exists"

# Step 2: Generate APP_KEY if needed
if grep -q "PLACEHOLDER_REGENERATE_ON_SERVER" .env; then
    echo ""
    echo "🔑 Generating new APP_KEY..."
    php artisan key:generate --force
    if [ $? -ne 0 ]; then
        echo "❌ Failed to generate APP_KEY"
        exit 1
    fi
    echo "✓ APP_KEY generated"
fi

# Step 3: Run migrations
echo ""
echo "🔧 Running database migrations..."
php artisan migrate --force
if [ $? -ne 0 ]; then
    echo "❌ Migration failed"
    echo "   Check your database credentials in .env"
    exit 1
fi
echo "✓ Migrations completed"

# Step 4: Create storage symlink
echo ""
echo "🔗 Creating storage symlink..."
php artisan storage:link 2>/dev/null
if [ $? -ne 0 ]; then
    echo "⚠️  Symlink creation failed (common on shared hosting)"
    echo "   Manually copy storage/app/public to public/storage if needed"
else
    echo "✓ Storage symlink created"
fi

# Step 5: Set permissions
echo ""
echo "🔐 Setting directory permissions..."
chmod -R 755 storage bootstrap/cache 2>/dev/null
chmod -R 775 storage/logs storage/framework storage/app 2>/dev/null
if [ $? -eq 0 ]; then
    echo "✓ Permissions set"
else
    echo "⚠️  Permission setting may have failed (check manually)"
fi

# Step 6: Optimize for production
echo ""
echo "⚡ Optimizing for production..."

php artisan config:cache
if [ $? -eq 0 ]; then
    echo "✓ Config cached"
fi

php artisan route:cache
if [ $? -eq 0 ]; then
    echo "✓ Routes cached"
fi

php artisan view:cache
if [ $? -eq 0 ]; then
    echo "✓ Views cached"
fi

# Step 7: Summary
echo ""
echo "================================================="
echo "  ✅ Deployment Complete!"
echo "================================================="
echo ""
echo "Next steps:"
echo "1. Enable SSL (Let's Encrypt) in cPanel"
echo "2. Test your site at: https://acroclinic.pl"
echo "3. Create first admin user by registering and approving in database"
echo ""
echo "Troubleshooting:"
echo "- If 500 error: Check storage/logs/laravel.log"
echo "- If DB error: Verify .env database credentials"
echo "- If assets missing: Check public/ directory permissions"
echo ""
