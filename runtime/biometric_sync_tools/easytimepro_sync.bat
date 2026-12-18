@echo off
title EasyTimePro to Runtime HRMS Sync Service
color 0A

echo ========================================================
echo   EasyTimePro to Runtime HRMS Live Auto-Sync Agent
echo ========================================================
echo.

cd /d "%~dp0"

:: Check if Python is installed
set "PYTHON_CMD=python"
python --version >nul 2>&1
if %errorlevel% neq 0 (
    if exist "%~dp0..\easytimepro-v9.0.7-win-x64 (2)\python_support\Python37\python.exe" (
        set "PYTHON_CMD=%~dp0..\easytimepro-v9.0.7-win-x64 (2)\python_support\Python37\python.exe"
        echo [INFO] Found bundled Python at %PYTHON_CMD%
    ) else (
        echo [ERROR] Python is not installed or not in PATH!
        echo Please install Python 3 from https://www.python.org/downloads/
        echo Make sure to check 'Add Python to PATH' during installation.
        echo.
        pause
        exit /b
    )
)

:: Install required library if missing
echo Checking database drivers...
%PYTHON_CMD% -c "import psycopg2" >nul 2>&1
if %errorlevel% neq 0 (
    echo Installing psycopg2-binary driver...
    pip install psycopg2-binary
)

echo Starting Live Biometric Sync...
echo Press Ctrl+C to stop.
echo.

%PYTHON_CMD% easytimepro_sync.py

pause
