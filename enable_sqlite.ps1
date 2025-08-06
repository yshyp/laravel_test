# PowerShell script to enable SQLite extensions in Laragon PHP
# Run this script as Administrator

$phpIniPath = "C:\laragon\bin\php\php-8.1.27-nts-Win32-vs16-x64\php.ini"

Write-Host "Enabling SQLite extensions in PHP configuration..." -ForegroundColor Green
Write-Host "PHP.ini path: $phpIniPath" -ForegroundColor Yellow

# Check if php.ini exists
if (-not (Test-Path $phpIniPath)) {
    Write-Host "Error: PHP.ini file not found at $phpIniPath" -ForegroundColor Red
    exit 1
}

# Read the current php.ini content
$content = Get-Content $phpIniPath -Raw

# Enable pdo_sqlite extension
if ($content -match ";extension=pdo_sqlite") {
    $content = $content -replace ";extension=pdo_sqlite", "extension=pdo_sqlite"
    Write-Host "Enabled pdo_sqlite extension" -ForegroundColor Green
} elseif ($content -match "extension=pdo_sqlite") {
    Write-Host "pdo_sqlite extension already enabled" -ForegroundColor Green
} else {
    Write-Host "pdo_sqlite extension line not found, adding it..." -ForegroundColor Yellow
    $content += "`nextension=pdo_sqlite`n"
}

# Enable sqlite3 extension
if ($content -match ";extension=sqlite3") {
    $content = $content -replace ";extension=sqlite3", "extension=sqlite3"
    Write-Host "Enabled sqlite3 extension" -ForegroundColor Green
} elseif ($content -match "extension=sqlite3") {
    Write-Host "sqlite3 extension already enabled" -ForegroundColor Green
} else {
    Write-Host "sqlite3 extension line not found, adding it..." -ForegroundColor Yellow
    $content += "`nextension=sqlite3`n"
}

# Write the updated content back to php.ini
try {
    Set-Content -Path $phpIniPath -Value $content -Encoding UTF8
    Write-Host "PHP.ini updated successfully" -ForegroundColor Green
} catch {
    Write-Host "Error: Failed to update PHP.ini. Try running as Administrator." -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Next steps:" -ForegroundColor Cyan
Write-Host "1. Restart Laragon (Stop All -> Start All)" -ForegroundColor White
Write-Host "2. Run: php -m | findstr sqlite" -ForegroundColor White
Write-Host "3. If extensions are enabled, run: php artisan migrate:fresh" -ForegroundColor White 