@echo off
REM Windows deployment preparation script for LH.pl
REM Run this in PowerShell or CMD before uploading

echo ================================================
echo   Preparing Acroclinic for LH.pl Deployment
echo ================================================
echo.

REM Check if artisan exists
if not exist "artisan" (
    echo [ERROR] Must run from project root directory
    exit /b 1
)

echo [1/5] Building assets...
call npm run build
if errorlevel 1 (
    echo [ERROR] Asset build failed
    exit /b 1
)

echo.
echo [2/5] Minifying CSS...
call npm run minify:css
if errorlevel 1 (
    echo [WARNING] CSS minification failed ^(non-critical^)
)

echo.
echo [3/5] Installing production dependencies...
call composer install --no-dev --optimize-autoloader --no-interaction
if errorlevel 1 (
    echo [ERROR] Composer install failed
    exit /b 1
)

echo.
echo [4/5] Clearing development caches...
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo.
echo [5/5] Creating deployment checklist...
(
echo DEPLOYMENT CHECKLIST FOR LH.pl
echo ================================
echo.
echo BEFORE UPLOAD:
echo [x] Assets built ^(npm run build^)
echo [x] Production dependencies installed
echo [x] Caches cleared
echo.
echo ON LH.PL SERVER ^(cPanel^):
echo [ ] 1. Create MySQL database in cPanel
echo        - Note: database name, username, password
echo.       
echo [ ] 2. Upload files via FTP/SFTP
echo        - Upload entire project folder
echo        - Exclude: node_modules/, .git/, tests/
echo.       
echo [ ] 3. Set Document Root to: public_html/public
echo        - In cPanel -^> Domains -^> Document Root
echo.       
echo [ ] 4. Copy .env.production to .env
echo        - Fill in database credentials
echo.       
echo [ ] 5. Generate new APP_KEY:
echo        php artisan key:generate
echo.       
echo [ ] 6. Run migrations:
echo        php artisan migrate --force
echo.       
echo [ ] 7. Create storage symlink:
echo        php artisan storage:link
echo        ^(If fails, manually copy storage/app/public to public/storage^)
echo.       
echo [ ] 8. Set permissions:
echo        chmod -R 755 storage bootstrap/cache
echo        chmod -R 775 storage/logs
echo.       
echo [ ] 9. Cache for production:
echo        php artisan config:cache
echo        php artisan route:cache
echo        php artisan view:cache
echo.       
echo [ ] 10. Enable SSL ^(Let's Encrypt^) in cPanel
echo.
echo [ ] 11. Test the site:
echo        - Homepage loads
echo        - Login/Register works
echo        - Admin panel accessible
) > DEPLOY_CHECKLIST.txt

echo.
echo ================================================
echo   Preparation Complete!
echo ================================================
echo.
echo Deployment checklist created: DEPLOY_CHECKLIST.txt
echo.
echo Next steps:
echo 1. Review .env.production - update database credentials
echo 2. Upload files to LH.pl via FTP ^(exclude: node_modules, .git, tests^)
echo 3. Follow DEPLOY_CHECKLIST.txt on the server
echo.
echo Files ready for upload!
echo.
pause
