@echo off
:: Batch script to automatically create Windows Scheduled Task for 24x7 Sync
echo ========================================================
echo   Auto-Installing EasyTimePro Sync in Task Scheduler
echo ========================================================
echo.

:: Check Admin privileges
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Please RIGHT-CLICK on this file and choose 'Run as administrator'!
    echo.
    pause
    exit /b
)

set SCRIPT_DIR=%~dp0
set VBS_PATH=%SCRIPT_DIR%run_silently.vbs

echo Registering Task 'EasyTimePro_HRMS_Sync' to run at system startup...
schtasks /create /tn "EasyTimePro_HRMS_Sync" /tr "wscript.exe \"%VBS_PATH%\"" /sc onstart /ru "SYSTEM" /rl HIGHEST /f

if %errorlevel% equ 0 (
    echo.
    echo [SUCCESS] Windows Task created successfully!
    echo It will now run 24x7 silently in background on every system boot.
    echo.
    echo Starting the task right now...
    schtasks /run /tn "EasyTimePro_HRMS_Sync"
    echo [DONE] Sync is now LIVE and running in the background!
) else (
    echo [FAILED] Could not register task. Please follow the manual steps.
)

echo.
pause
