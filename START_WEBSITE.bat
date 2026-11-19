@echo off
title ApexStore - E-Commerce Platform Launcher
color 0A
echo ======================================================================
echo           APEXSTORE ENTERPRISE E-COMMERCE PLATFORM
echo ======================================================================
echo.

echo [1/3] Checking MySQL / MariaDB Database Server...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo   -> MySQL is already running!
) else (
    echo   -> Starting MySQL server...
    start /B "" "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini"
    timeout /t 3 /nobreak >NUL
    echo   -> MySQL started successfully.
)

echo.
echo [2/3] Starting Laravel Web Server on port 8000...
tasklist /FI "WINDOWTITLE eq ApexStore Web Server*" 2>NUL | find /I /N "php.exe">NUL
start "ApexStore Web Server" "C:\xampp\php\php.exe" artisan serve --port=8000

timeout /t 2 /nobreak >NUL

echo.
echo [3/3] Opening Storefront and Admin in your default browser...
start http://127.0.0.1:8000
start http://127.0.0.1:8000/admin/login

echo.
echo ======================================================================
echo                      SYSTEM IS NOW ONLINE!
echo ======================================================================
echo.
echo   Storefront:  http://127.0.0.1:8000
echo   Admin Panel: http://127.0.0.1:8000/admin/login
echo.
echo   ADMIN CREDENTIALS:
echo     Email:    admin@ecommerce.test
echo     Password: Admin@12345
echo.
echo   CUSTOMER DEMO CREDENTIALS:
echo     Email:    customer@ecommerce.test
echo     Password: Customer@12345
echo.
echo   COUPON CODES:
echo     WELCOME10  (10%% off)
echo     FLAT500    (Flat Rs 500 off)
echo.
echo   NOTE: Keep this window or the background server window open.
echo   To stop the website anytime, run STOP_WEBSITE.bat.
echo ======================================================================
pause
