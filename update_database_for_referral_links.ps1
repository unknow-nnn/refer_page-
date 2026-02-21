# =============================================
# Database Update Script for Unique Referral Links
# =============================================
# This script updates the database to support unique referral links

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Database Update for Unique Referral Links" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Configuration
$mysqlPath = "C:\xampp\mysql\bin\mysql.exe"
$dbName = "architects_hive_referral"
$updateFiles = @(
    "database\add_referrer_id_column.sql",
    "database\update_procedure_with_referrer_id.sql",
    "database\update_get_stats_with_referrer_id.sql"
)

# Check if MySQL is accessible
if (-not (Test-Path $mysqlPath)) {
    Write-Host "❌ MySQL not found at: $mysqlPath" -ForegroundColor Red
    Write-Host "Please ensure XAMPP is installed correctly." -ForegroundColor Yellow
    exit 1
}

# Get MySQL password
Write-Host "Enter MySQL root password (press Enter if no password): " -NoNewline -ForegroundColor Yellow
$password = Read-Host -AsSecureString
$passwordPlain = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($password))

Write-Host ""
Write-Host "Starting database updates..." -ForegroundColor Green
Write-Host ""

# Execute each update file
foreach ($file in $updateFiles) {
    $filePath = Join-Path $PSScriptRoot $file
    
    if (-not (Test-Path $filePath)) {
        Write-Host "⚠️  File not found: $file" -ForegroundColor Yellow
        continue
    }
    
    Write-Host "📄 Executing: $file" -ForegroundColor Cyan
    
    try {
        if ($passwordPlain) {
            & $mysqlPath -u root -p"$passwordPlain" $dbName -e "source $filePath" 2>&1 | Out-Null
        }
        else {
            & $mysqlPath -u root $dbName -e "source $filePath" 2>&1 | Out-Null
        }
        
        if ($LASTEXITCODE -eq 0) {
            Write-Host "   ✅ Success" -ForegroundColor Green
        }
        else {
            Write-Host "   ❌ Failed" -ForegroundColor Red
        }
    }
    catch {
        Write-Host "   ❌ Error: $_" -ForegroundColor Red
    }
    
    Write-Host ""
}

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Database Update Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host "1. Open your browser to: http://localhost/refer_page_2/" -ForegroundColor White
Write-Host "2. Enter your phone number in the referral form" -ForegroundColor White
Write-Host "3. Your unique referral link will be generated automatically!" -ForegroundColor White
Write-Host ""
