@echo off
echo ========================================================
echo       DOXA OS - Windows Desktop EXE Builder
echo ========================================================

set CSC=C:\Windows\Microsoft.NET\Framework64\v4.0.30319\csc.exe
if not exist "%CSC%" set CSC=C:\Windows\Microsoft.NET\Framework\v4.0.30319\csc.exe

if not exist "%CSC%" (
    echo [ERROR] csc.exe compiler not found on this system.
    pause
    exit /b 1
)

cd /d "%~dp0"
echo [1/4] Compiling DoxaOS.exe...
"%CSC%" /nologo /target:winexe /out:DoxaOS.exe /win32icon:..\public\assets\images\doxa_favicon.ico DoxaApp.cs
if %errorlevel% neq 0 (
    echo [ERROR] Failed to compile DoxaOS.exe
    pause
    exit /b %errorlevel%
)

echo [2/4] Compiling DoxaOS-Setup.exe...
"%CSC%" /nologo /target:winexe /out:DoxaOS-Setup.exe /win32icon:..\public\assets\images\doxa_favicon.ico /resource:DoxaOS.exe,DoxaAppExe /resource:..\public\assets\images\doxa_favicon.ico,DoxaAppIcon Setup.cs
if %errorlevel% neq 0 (
    echo [ERROR] Failed to compile DoxaOS-Setup.exe
    pause
    exit /b %errorlevel%
)

echo [3/4] Copying Setup.exe to public/downloads/...
copy /y DoxaOS-Setup.exe "..\public\downloads\DoxaOS-Setup.exe" >nul

echo [4/4] Updating local installation in AppData...
if not exist "%LOCALAPPDATA%\DoxaOS" mkdir "%LOCALAPPDATA%\DoxaOS"
copy /y DoxaOS.exe "%LOCALAPPDATA%\DoxaOS\DoxaOS.exe" >nul
copy /y "..\public\assets\images\doxa_favicon.ico" "%LOCALAPPDATA%\DoxaOS\DoxaOS.ico" >nul

echo ========================================================
echo [SUCCESS] DoxaOS.exe and DoxaOS-Setup.exe built successfully!
echo ========================================================
