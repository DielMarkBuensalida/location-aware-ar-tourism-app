@echo off
REM Server startup script for local development

echo.
echo ========================================
echo  Heritage AR Trail - Local Development
echo ========================================
echo.

REM Check if PHP is available
php -v >nul 2>&1
if errorlevel 1 (
    echo ERROR: PHP not found in PATH
    echo.
    echo Please add PHP to your system PATH:
    echo 1. Download PHP from https://windows.php.net/download/
    echo 2. Extract to a folder (e.g., C:\php)
    echo 3. Add the folder to system PATH environment variable
    echo.
    pause
    exit /b 1
)

REM Check if database exists, if not run migration
if not exist app.db (
    echo Initializing database...
    php migrate-sqlite.php
    if errorlevel 1 (
        echo ERROR: Database migration failed
        pause
        exit /b 1
    )
    echo.
)

REM Display connection info
echo.
echo Application Starting...
echo ========================================
echo.
echo Web Application: http://localhost:8000
echo Admin Dashboard:  http://localhost:8000/admin/
echo Demo Admin:       admin / admin123
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

REM Start PHP development server
php -S localhost:8000

pause
