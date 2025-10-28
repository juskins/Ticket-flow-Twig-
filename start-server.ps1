# TicketFlow Development Server
# Starting server at http://localhost:8000
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  TicketFlow - Twig Version" -ForegroundColor Green
Write-Host "  Starting Development Server..." -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Server will start at: http://localhost:8000" -ForegroundColor Yellow
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Yellow
Write-Host ""

$projectPath = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $projectPath

# Check if PHP is installed
try {
    $phpVersion = php -v
    Write-Host "PHP Version:" -ForegroundColor Green
    Write-Host $phpVersion[0] -ForegroundColor White
    Write-Host ""
} catch {
    Write-Host "ERROR: PHP is not installed or not in PATH" -ForegroundColor Red
    Write-Host "Please install PHP from: https://windows.php.net/download/" -ForegroundColor Yellow
    pause
    exit
}

# Start the server
Write-Host "Starting server..." -ForegroundColor Green
php -S localhost:8000 -t public
