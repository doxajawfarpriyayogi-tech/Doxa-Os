@echo off
echo Building DoxaTrackerAgent.exe...
set CSC=C:\Windows\Microsoft.NET\Framework64\v4.0.30319\csc.exe
if not exist "%CSC%" (
    echo ERROR: .NET 4.x csc.exe not found!
    pause
    exit /b 1
)
"%CSC%" /target:winexe /out:installer\DoxaTrackerAgent.exe /r:System.Windows.Forms.dll /r:System.Drawing.dll /r:System.Security.dll installer\DoxaTrackerAgent.cs
if %ERRORLEVEL% NEQ 0 (
    echo Build failed!
    pause
    exit /b 1
)
echo SUCCESS: Built installer\DoxaTrackerAgent.exe
echo Run installer\DoxaTrackerAgent.exe once on each staff laptop to sign in and enable Windows Startup auto-tracking.
pause
