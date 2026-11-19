@echo off
title ApexStore - Stop Services
color 0C
echo ======================================================================
echo                STOPPING APEXSTORE E-COMMERCE SERVICES
echo ======================================================================
echo.

echo Stopping Laravel Web Server...
taskkill /F /IM php.exe /T 2>NUL
if "%ERRORLEVEL%"=="0" (
    echo   -> PHP Artisan Serve stopped.
) else (
    echo   -> PHP server was not running.
)

echo.
echo Stopping MySQL Server...
"C:\xampp\mysql\bin\mysqladmin.exe" -u root shutdown 2>NUL
if "%ERRORLEVEL%"=="0" (
    echo   -> MySQL stopped gracefully.
) else (
    taskkill /F /IM mysqld.exe 2>NUL
    echo   -> MySQL process terminated.
)

echo.
echo ======================================================================
echo                     ALL SERVICES HAVE STOPPED
echo ======================================================================
echo To start again anytime, double-click START_WEBSITE.bat.
pause
