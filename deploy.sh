#!/bin/bash
# Prepare application for LH.pl deployment
# Run this script BEFORE uploading files

echo "🚀 Preparing Acroclinic for LH.pl..."
echo ""

# Check if we're in project root
if [ ! -f "artisan" ]; then
    echo "❌ Error: Must run from project root directory"
    exit 1
fi

# Build assets
echo "📦 Building assets..."
npm run build
if [ $? -ne 0 ]; then
    echo "❌ Asset build failed"
    exit 1
fi

echo "🎨 Minifying CSS..."
npm run minify:css
if [ $? -ne 0 ]; then
    echo "⚠️  CSS minification failed (non-critical)"
fi

# Install production dependencies
echo "📥 Installing production dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction
if [ $? -ne 0 ]; then
    echo "❌ Composer install failed"
    exit 1
fi

# Clear dev caches
echo "🧹 Clearing development caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Create deployment package info
echo ""
echo "📋 Creating deployment checklist..."
cat > DEPLOY_CHECKLIST.txt << 'EOF'
DEPLOYMENT CHECKLIST FOR LH.pl
================================

BEFORE UPLOAD:
✓ Assets built (npm run build)
✓ Production dependencies installed
✓ Caches cleared

ON LH.PL SERVER (cPanel):
[ ] 1. Create MySQL database in cPanel
       - Note: database name, username, password
       
[ ] 2. Upload files via FTP/SFTP
       - Upload entire project folder
       - Exclude: node_modules/, .git/, tests/
       
[ ] 3. Set Document Root to: public_html/public
       - In cPanel -> Domains -> Document Root
       
[ ] 4. Copy .env.production to .env
       - Fill in database credentials
       
[ ] 5. Generate new APP_KEY:
       php artisan key:generate
       
[ ] 6. Run migrations:
       php artisan migrate --force
       
[ ] 7. Create storage symlink:
       php artisan storage:link
       (If fails, manually copy storage/app/public to public/storage)
       
[ ] 8. Set permissions:
       chmod -R 755 storage bootstrap/cache
       chmod -R 775 storage/logs
       
[ ] 9. Cache for production:
       php artisan config:cache
       php artisan route:cache
       php artisan view:cache
       
[ ] 10. Enable SSL (Let's Encrypt) in cPanel

[ ] 11. Test the site:
       - Homepage loads
       - Login/Register works
       - Admin panel accessible
       
ROLLBACK PLAN:
- Keep backup of database before migration
- Keep old .env for quick restore
EOF

echo ""
echo "✅ Preparation complete!"
echo ""
echo "📄 Deployment checklist created: DEPLOY_CHECKLIST.txt"
echo ""
echo "Next steps:"
echo "1. Review .env.production - update database credentials"
echo "2. Upload files to LH.pl via FTP (exclude: node_modules, .git, tests)"
echo "3. Follow DEPLOY_CHECKLIST.txt on the server"
echo ""
echo "Files ready for upload!"
