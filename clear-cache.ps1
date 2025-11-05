# Laravel Cache Clear Script for Windows PowerShell
# Use this script to clear all caches after updating .env or configuration

Write-Host "🔄 Clearing Laravel Caches..." -ForegroundColor Cyan

# Clear configuration cache
Write-Host "  ▹ Clearing config cache..." -ForegroundColor Yellow
php artisan config:clear
if ($LASTEXITCODE -eq 0) {
    Write-Host "    ✓ Config cache cleared" -ForegroundColor Green
} else {
    Write-Host "    ✗ Failed to clear config cache" -ForegroundColor Red
}

# Clear application cache
Write-Host "  ▹ Clearing application cache..." -ForegroundColor Yellow
php artisan cache:clear
if ($LASTEXITCODE -eq 0) {
    Write-Host "    ✓ Application cache cleared" -ForegroundColor Green
} else {
    Write-Host "    ✗ Failed to clear application cache" -ForegroundColor Red
}

# Clear view cache
Write-Host "  ▹ Clearing view cache..." -ForegroundColor Yellow
php artisan view:clear
if ($LASTEXITCODE -eq 0) {
    Write-Host "    ✓ View cache cleared" -ForegroundColor Green
} else {
    Write-Host "    ✗ Failed to clear view cache" -ForegroundColor Red
}

# Clear route cache
Write-Host "  ▹ Clearing route cache..." -ForegroundColor Yellow
php artisan route:clear
if ($LASTEXITCODE -eq 0) {
    Write-Host "    ✓ Route cache cleared" -ForegroundColor Green
} else {
    Write-Host "    ✗ Failed to clear route cache" -ForegroundColor Red
}

Write-Host "`n✅ All caches cleared successfully!" -ForegroundColor Green
Write-Host "`n📝 Next steps:" -ForegroundColor Cyan
Write-Host "  1. Update NGROK_URL in .env with your ngrok URL"
Write-Host "  2. Run: composer run dev"
Write-Host "  3. Access your app via: https://your-ngrok-id.ngrok.io"
