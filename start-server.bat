@echo off
echo ========================================
echo   TicketFlow - Twig Version
echo   Starting Development Server...
echo ========================================
echo.
echo Server will start at: http://localhost:8000
echo Press Ctrl+C to stop the server
echo.
cd /d "%~dp0"
php -S localhost:8000 -t public
pause
