@echo off
echo ========================================
echo Christian Aid Laravel Setup
echo ========================================
echo.

echo Step 1: Creating upload directories...
if not exist "public\uploads" mkdir public\uploads
if not exist "public\uploads\projects" mkdir public\uploads\projects
if not exist "public\uploads\posts" mkdir public\uploads\posts
echo Upload directories created!
echo.

echo Step 2: Running migrations...
php artisan migrate
echo.

echo Step 3: Creating admin account...
php artisan tinker --execute="App\Models\Admin::create(['username' => 'admin', 'password' => bcrypt('password123')]);"
echo Admin account created!
echo Username: admin
echo Password: password123
echo.

echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo You can now start the development server with:
echo php artisan serve
echo.
echo Access the application at:
echo - Public Site: http://localhost:8000
echo - Admin Panel: http://localhost:8000/admin/login
echo.
pause
