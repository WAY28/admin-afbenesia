# ============================================================
#  SETUP OTOMATIS - Laravel Project (admin.afbenesia.com)
#  Jalankan di PowerShell sebagai Administrator
# ============================================================

$ErrorActionPreference = "Stop"

function Write-Step($msg) {
    Write-Host "`n========================================" -ForegroundColor Cyan
    Write-Host "  $msg" -ForegroundColor Cyan
    Write-Host "========================================" -ForegroundColor Cyan
}

function Write-OK($msg) {
    Write-Host "[OK] $msg" -ForegroundColor Green
}

function Write-Fail($msg) {
    Write-Host "[GAGAL] $msg" -ForegroundColor Red
}

function Check-Command($cmd) {
    return [bool](Get-Command $cmd -ErrorAction SilentlyContinue)
}

# ============================================================
# CEK LOKASI PROJECT
# ============================================================
Write-Step "Mencari folder project..."

$scriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path
$projectPath = $scriptDir

# Cek apakah ada artisan (tanda folder Laravel)
if (-not (Test-Path "$projectPath\artisan")) {
    # Coba cari di subfolder
    $sub = Get-ChildItem $projectPath -Directory | Where-Object { Test-Path "$($_.FullName)\artisan" } | Select-Object -First 1
    if ($sub) {
        $projectPath = $sub.FullName
    } else {
        Write-Fail "Folder project Laravel tidak ditemukan! Pastikan script ini ada di dalam folder project."
        pause
        exit 1
    }
}

Write-OK "Project ditemukan: $projectPath"
Set-Location $projectPath

# ============================================================
# STEP 1 - CEK & INSTALL PHP
# ============================================================
Write-Step "STEP 1: Cek PHP..."

if (Check-Command "php") {
    $phpVer = php -r "echo PHP_VERSION;"
    Write-OK "PHP sudah terinstall: v$phpVer"
} else {
    Write-Host "PHP belum terinstall. Menginstall via winget..." -ForegroundColor Yellow
    
    if (Check-Command "winget") {
        winget install --id=PHP.PHP.8.4 -e --silent
        $env:PATH += ";C:\php"
        [Environment]::SetEnvironmentVariable("PATH", $env:PATH + ";C:\php", "Machine")
        Write-OK "PHP berhasil diinstall!"
    } else {
        Write-Host ""
        Write-Host "Winget tidak tersedia. Download PHP manual:" -ForegroundColor Red
        Write-Host "  https://windows.php.net/download/" -ForegroundColor Yellow
        Write-Host "  Pilih: VS16 x64 Non Thread Safe -> Extract ke C:\php" -ForegroundColor Yellow
        Write-Host "  Lalu tambahkan C:\php ke PATH environment variable" -ForegroundColor Yellow
        Write-Host ""
        pause
        exit 1
    }
}

# ============================================================
# STEP 2 - CEK & INSTALL COMPOSER
# ============================================================
Write-Step "STEP 2: Cek Composer..."

if (Check-Command "composer") {
    Write-OK "Composer sudah terinstall."
} else {
    Write-Host "Composer belum terinstall. Mengdownload installer..." -ForegroundColor Yellow
    
    $composerInstaller = "$env:TEMP\ComposerSetup.exe"
    Invoke-WebRequest -Uri "https://getcomposer.org/Composer-Setup.exe" -OutFile $composerInstaller
    Write-Host "Menjalankan installer Composer (ikuti langkah di layar)..." -ForegroundColor Yellow
    Start-Process -FilePath $composerInstaller -Wait
    Remove-Item $composerInstaller -Force

    # Refresh PATH
    $env:PATH = [System.Environment]::GetEnvironmentVariable("PATH", "Machine") + ";" + [System.Environment]::GetEnvironmentVariable("PATH", "User")

    if (Check-Command "composer") {
        Write-OK "Composer berhasil diinstall!"
    } else {
        Write-Fail "Composer gagal diinstall. Coba restart PowerShell lalu jalankan script ini lagi."
        pause
        exit 1
    }
}

# ============================================================
# STEP 3 - CEK & INSTALL NODE.JS
# ============================================================
Write-Step "STEP 3: Cek Node.js..."

if (Check-Command "node") {
    $nodeVer = node -v
    Write-OK "Node.js sudah terinstall: $nodeVer"
} else {
    Write-Host "Node.js belum terinstall. Menginstall via winget..." -ForegroundColor Yellow
    
    if (Check-Command "winget") {
        winget install --id=OpenJS.NodeJS.LTS -e --silent
        $env:PATH = [System.Environment]::GetEnvironmentVariable("PATH", "Machine") + ";" + [System.Environment]::GetEnvironmentVariable("PATH", "User")
        Write-OK "Node.js berhasil diinstall!"
    } else {
        Write-Host "Download Node.js manual di: https://nodejs.org" -ForegroundColor Yellow
        pause
        exit 1
    }
}

# ============================================================
# STEP 4 - COMPOSER INSTALL
# ============================================================
Write-Step "STEP 4: Install dependency PHP (composer install)..."

composer install --no-interaction
Write-OK "Dependency PHP berhasil diinstall!"

# ============================================================
# STEP 5 - BUAT FILE .ENV
# ============================================================
Write-Step "STEP 5: Setup file .env..."

if (Test-Path ".env") {
    Write-OK "File .env sudah ada, dilewati."
} else {
    Copy-Item ".env.example" ".env"
    Write-OK "File .env berhasil dibuat!"
}

# ============================================================
# STEP 6 - GENERATE APP KEY
# ============================================================
Write-Step "STEP 6: Generate Application Key..."

php artisan key:generate --force
Write-OK "App key berhasil digenerate!"

# ============================================================
# STEP 7 - BUAT DATABASE SQLITE
# ============================================================
Write-Step "STEP 7: Setup database SQLite..."

if (-not (Test-Path "database\database.sqlite")) {
    New-Item -Path "database\database.sqlite" -ItemType File | Out-Null
    Write-OK "File database.sqlite dibuat!"
} else {
    Write-OK "database.sqlite sudah ada."
}

# ============================================================
# STEP 8 - MIGRASI DATABASE
# ============================================================
Write-Step "STEP 8: Migrasi database..."

php artisan migrate --force
Write-OK "Migrasi database berhasil!"

# ============================================================
# STEP 9 - NPM INSTALL
# ============================================================
Write-Step "STEP 9: Install dependency Node.js (npm install)..."

npm install
Write-OK "Dependency Node.js berhasil diinstall!"

# ============================================================
# SELESAI - CARA MENJALANKAN
# ============================================================
Write-Host ""
Write-Host "============================================" -ForegroundColor Green
Write-Host "   SETUP SELESAI! Project siap dijalankan  " -ForegroundColor Green
Write-Host "============================================" -ForegroundColor Green
Write-Host ""
Write-Host "Untuk menjalankan project, buka 2 terminal:" -ForegroundColor White
Write-Host ""
Write-Host "  Terminal 1 (Laravel):" -ForegroundColor Yellow
Write-Host "    php artisan serve" -ForegroundColor Cyan
Write-Host ""
Write-Host "  Terminal 2 (Vite/Frontend):" -ForegroundColor Yellow
Write-Host "    npm run dev" -ForegroundColor Cyan
Write-Host ""
Write-Host "  Lalu buka browser ke: http://localhost:8000" -ForegroundColor Green
Write-Host ""

pause
