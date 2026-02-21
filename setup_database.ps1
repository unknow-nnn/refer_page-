# Architects Hive Referral Database Setup Script
# This script will import the database schema into MySQL

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Architects Hive Referral Database Setup" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Configuration
$mysqlPath = "C:\xampp\mysql\bin\mysql.exe"
$schemaFile = "database\schema.sql"
$dbName = "architects_hive_referral"

# Check if MySQL exists
if (-not (Test-Path $mysqlPath)) {
    Write-Host "ERROR: MySQL not found at $mysqlPath" -ForegroundColor Red
    Write-Host "Please ensure XAMPP is installed correctly." -ForegroundColor Yellow
    exit 1
}

# Check if schema file exists
if (-not (Test-Path $schemaFile)) {
    Write-Host "ERROR: Schema file not found at $schemaFile" -ForegroundColor Red
    exit 1
}

Write-Host "Found MySQL at: $mysqlPath" -ForegroundColor Green
Write-Host "Found schema file at: $schemaFile" -ForegroundColor Green
Write-Host ""

# Prompt for MySQL password
Write-Host "Enter MySQL root password (press Enter if no password):" -ForegroundColor Yellow
$password = Read-Host -AsSecureString
$plainPassword = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($password))

Write-Host ""
Write-Host "Importing database schema..." -ForegroundColor Cyan

try {
    if ([string]::IsNullOrEmpty($plainPassword)) {
        # No password
        & $mysqlPath -u root < $schemaFile 2>&1 | Out-Null
    } else {
        # With password
        & $mysqlPath -u root -p"$plainPassword" < $schemaFile 2>&1 | Out-Null
    }
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host ""
        Write-Host "========================================" -ForegroundColor Green
        Write-Host "SUCCESS! Database setup completed!" -ForegroundColor Green
        Write-Host "========================================" -ForegroundColor Green
        Write-Host ""
        Write-Host "Database Name: $dbName" -ForegroundColor Cyan
        Write-Host ""
        Write-Host "Next Steps:" -ForegroundColor Yellow
        Write-Host "1. Start Apache and MySQL in XAMPP Control Panel" -ForegroundColor White
        Write-Host "2. Open http://localhost/refer_page_2/ in your browser" -ForegroundColor White
        Write-Host "3. Test the referral form submission" -ForegroundColor White
        Write-Host "4. View admin dashboard at http://localhost/refer_page_2/admin/dashboard.html" -ForegroundColor White
        Write-Host ""
        Write-Host "API Endpoints:" -ForegroundColor Yellow
        Write-Host "- Submit Referral: http://localhost/refer_page_2/api/submit_referral.php" -ForegroundColor White
        Write-Host "- Get Stats: http://localhost/refer_page_2/api/get_stats.php?phone=XXXXXXXXXX" -ForegroundColor White
        Write-Host "- Get Referrals: http://localhost/refer_page_2/api/get_referrals.php" -ForegroundColor White
        Write-Host ""
    } else {
        throw "MySQL import failed with exit code $LASTEXITCODE"
    }
} catch {
    Write-Host ""
    Write-Host "ERROR: Failed to import database" -ForegroundColor Red
    Write-Host $_.Exception.Message -ForegroundColor Red
    Write-Host ""
    Write-Host "Troubleshooting:" -ForegroundColor Yellow
    Write-Host "1. Ensure MySQL is running in XAMPP Control Panel" -ForegroundColor White
    Write-Host "2. Check if the password is correct" -ForegroundColor White
    Write-Host "3. Try importing manually via phpMyAdmin" -ForegroundColor White
    exit 1
}
