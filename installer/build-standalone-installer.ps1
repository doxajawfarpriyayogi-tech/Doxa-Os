# Build Standalone Package Script for DOXA OS
param(
    [string]$OutputDir = "$PSScriptRoot\build_output",
    [string]$StagingDir = "$PSScriptRoot\build_staging",
    [switch]$SkipStaging = $false
)

$ErrorActionPreference = "Stop"
Add-Type -AssemblyName System.IO.Compression.FileSystem

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "       DOXA OS - Complete Standalone Package Builder       " -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

$ProjectRoot = Resolve-Path "$PSScriptRoot\.."
$DoxaStaging = "$StagingDir\DoxaOS"

if (!(Test-Path $OutputDir)) {
    New-Item -ItemType Directory -Path $OutputDir -Force | Out-Null
}

if ($SkipStaging -and (Test-Path "$DoxaStaging\app") -and (Test-Path "$DoxaStaging\engine")) {
    Write-Host "[INFO] Staging files already present. Skipping re-copying files..." -ForegroundColor Green
} else {
    if (Test-Path $StagingDir) {
        Write-Host "[1/7] Cleaning previous staging directory..."
        Remove-Item $StagingDir -Recurse -Force
    }

    New-Item -ItemType Directory -Path "$DoxaStaging\engine\php" -Force | Out-Null
    New-Item -ItemType Directory -Path "$DoxaStaging\engine\mysql\bin" -Force | Out-Null
    New-Item -ItemType Directory -Path "$DoxaStaging\engine\mysql\data" -Force | Out-Null
    New-Item -ItemType Directory -Path "$DoxaStaging\app" -Force | Out-Null

# ----------------------------------------------------
# 1. Package Portable PHP
# ----------------------------------------------------
Write-Host "[2/7] Packaging Portable PHP runtime..." -ForegroundColor Yellow
$PhpSource = "C:\xampp\php85"
if (!(Test-Path $PhpSource)) {
    $PhpSource = "C:\xampp\php"
}

Copy-Item "$PhpSource\*.dll" "$DoxaStaging\engine\php" -Force
Copy-Item "$PhpSource\php.exe" "$DoxaStaging\engine\php" -Force
if (Test-Path "$PhpSource\php-win.exe") {
    Copy-Item "$PhpSource\php-win.exe" "$DoxaStaging\engine\php" -Force
} else {
    Copy-Item "$PhpSource\php.exe" "$DoxaStaging\engine\php\php-win.exe" -Force
}
Copy-Item "$PhpSource\php.ini" "$DoxaStaging\engine\php" -Force
Copy-Item "$PhpSource\ext" "$DoxaStaging\engine\php\ext" -Recurse -Force

# ----------------------------------------------------
# 2. Package Portable MySQL / MariaDB
# ----------------------------------------------------
Write-Host "[3/7] Packaging Portable MySQL / MariaDB engine & database..." -ForegroundColor Yellow
$MysqlBin = "C:\xampp\mysql\bin"
Copy-Item "$MysqlBin\mysqld.exe" "$DoxaStaging\engine\mysql\bin" -Force
Copy-Item "$MysqlBin\*.dll" "$DoxaStaging\engine\mysql\bin" -Force
Copy-Item "C:\xampp\mysql\share" "$DoxaStaging\engine\mysql\share" -Recurse -Force

# Copy database files
$MysqlData = "C:\xampp\mysql\data"
Copy-Item "$MysqlData\mysql" "$DoxaStaging\engine\mysql\data\mysql" -Recurse -Force
Copy-Item "$MysqlData\performance_schema" "$DoxaStaging\engine\mysql\data\performance_schema" -Recurse -Force
Copy-Item "$MysqlData\doxaos" "$DoxaStaging\engine\mysql\data\doxaos" -Recurse -Force
Copy-Item "$MysqlData\ib*" "$DoxaStaging\engine\mysql\data\" -Force
Copy-Item "$MysqlData\aria_log*" "$DoxaStaging\engine\mysql\data\" -Force

# Create clean my.ini
$MyIniContent = @"
[mysqld]
port=3307
bind-address=127.0.0.1
default-storage-engine=InnoDB
innodb_buffer_pool_size=24M
skip-name-resolve
skip-networking=0
max_connections=50
"@
$MyIniContent | Out-File -Encoding ascii "$DoxaStaging\engine\mysql\my.ini"

# ----------------------------------------------------
# 3. Package DOXA OS Application (All Blade Views, Controllers, Vendor)
# ----------------------------------------------------
Write-Host "[4/7] Packaging full DOXA OS application & all Blade files..." -ForegroundColor Yellow
$AppDirs = @("app", "bootstrap", "config", "database", "public", "resources", "routes", "storage", "vendor")
foreach ($dir in $AppDirs) {
    if (Test-Path "$ProjectRoot\$dir") {
        Write-Host "      -> Copying $dir..."
        Copy-Item "$ProjectRoot\$dir" "$DoxaStaging\app\$dir" -Recurse -Force
    }
}
Copy-Item "$ProjectRoot\artisan" "$DoxaStaging\app\artisan" -Force

# Create standalone production .env for the app
$EnvContent = @"
APP_NAME="Doxa Business OS"
APP_ENV=production
APP_KEY=base64:CxbIGSscHHEaC4DLJrNxnGXZZOY9xuEi1b4DIGJXmkg=
APP_DEBUG=false
APP_TIMEZONE=Asia/Kolkata
APP_URL=http://127.0.0.1:45678

APP_LOCALE=en
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=doxaos
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
SESSION_LIFETIME=120
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
LOG_CHANNEL=stack
LOG_LEVEL=error
"@
$EnvContent | Out-File -Encoding ascii "$DoxaStaging\app\.env"

# Ensure storage subdirectories exist
New-Item -ItemType Directory -Path "$DoxaStaging\app\storage\framework\cache\data" -Force | Out-Null
New-Item -ItemType Directory -Path "$DoxaStaging\app\storage\framework\sessions" -Force | Out-Null
New-Item -ItemType Directory -Path "$DoxaStaging\app\storage\framework\views" -Force | Out-Null
New-Item -ItemType Directory -Path "$DoxaStaging\app\storage\logs" -Force | Out-Null
}

# ----------------------------------------------------
# 4. Compile Desktop Launcher (DoxaOS.exe)
# ----------------------------------------------------
Write-Host "[5/7] Compiling DoxaOS.exe desktop launcher..." -ForegroundColor Yellow
$CscPath = "C:\Windows\Microsoft.NET\Framework64\v4.0.30319\csc.exe"
$Favicon = "$ProjectRoot\public\assets\images\doxa_favicon.ico"

& $CscPath /nologo /target:winexe /out:"$DoxaStaging\DoxaOS.exe" /win32icon:"$Favicon" /resource:"$Favicon",DoxaAppIcon "$PSScriptRoot\DoxaLauncher.cs"
Copy-Item $Favicon "$DoxaStaging\DoxaOS.ico" -Force

# Uninstaller script
$UninstallContent = @"
@echo off
echo ========================================================
echo             DOXA OS - Uninstall Wizard
echo ========================================================
echo This will remove DOXA OS from this computer.
pause
taskkill /F /IM mysqld.exe 2>nul
taskkill /F /IM php-win.exe 2>nul
taskkill /F /IM php.exe 2>nul
del "%USERPROFILE%\Desktop\DOXA OS.lnk" 2>nul
del "%APPDATA%\Microsoft\Windows\Start Menu\Programs\DOXA OS.lnk" 2>nul
echo Shortcuts removed. You can now delete this folder: %~dp0
pause
"@
$UninstallContent | Out-File -Encoding ascii "$DoxaStaging\uninstall.bat"

# ----------------------------------------------------
# 5. Compress Payload Archive
# ----------------------------------------------------
Write-Host "[6/7] Compressing standalone payload into doxaos_payload.zip..." -ForegroundColor Yellow
$PayloadZip = "$PSScriptRoot\doxaos_payload.zip"
if (Test-Path $PayloadZip) { Remove-Item $PayloadZip -Force }

[System.IO.Compression.ZipFile]::CreateFromDirectory($DoxaStaging, $PayloadZip, [System.IO.Compression.CompressionLevel]::Fastest, $false)
$ZipSizeMB = [math]::Round((Get-Item $PayloadZip).Length / 1MB, 2)
Write-Host "      -> Payload size: $ZipSizeMB MB" -ForegroundColor Green

# ----------------------------------------------------
# 6. Compile DoxaOS-Installer.exe Setup Wizard
# ----------------------------------------------------
Write-Host "[7/7] Compiling self-extracting DoxaOS-Installer.exe Setup Wizard..." -ForegroundColor Yellow
$InstallerExe = "$OutputDir\DoxaOS-Installer.exe"

& $CscPath /nologo /r:System.IO.Compression.FileSystem.dll /r:System.IO.Compression.dll /target:winexe /out:"$InstallerExe" /win32icon:"$Favicon" /resource:"$PayloadZip",DoxaPayload /resource:"$Favicon",DoxaAppIcon "$PSScriptRoot\DoxaStandaloneSetup.cs"

# Copy Installer to public/downloads and Desktop
Copy-Item $InstallerExe "$ProjectRoot\public\downloads\DoxaOS-Installer.exe" -Force
Copy-Item $InstallerExe "C:\Users\ADMIN\Desktop\DoxaOS-Installer.exe" -Force

Write-Host "==========================================================" -ForegroundColor Green
Write-Host " [SUCCESS] DoxaOS Standalone Installer Created!" -ForegroundColor Green
Write-Host " Output: $InstallerExe" -ForegroundColor Green
Write-Host " Desktop: C:\Users\ADMIN\Desktop\DoxaOS-Installer.exe" -ForegroundColor Green
Write-Host " Download URL: /downloads/DoxaOS-Installer.exe" -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Green
