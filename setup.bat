@echo off
REM Aj's Todo List - XAMPP Setup for Windows
REM Usage: setup.bat

echo.
echo Aj's Todo List - XAMPP Setup for Windows
echo =========================================
echo.

set XAMPP_PATH=C:\xampp
set HTDOCS_PATH=%XAMPP_PATH%\htdocs\ajtodolist

echo Creating XAMPP htdocs directory...
if not exist "%HTDOCS_PATH%" mkdir "%HTDOCS_PATH%"
echo Directory created: %HTDOCS_PATH%

echo.
echo Copying project files...
copy index.php "%HTDOCS_PATH%\" >nul && echo Copied index.php
copy api.php "%HTDOCS_PATH%\" >nul && echo Copied api.php
copy config.php "%HTDOCS_PATH%\" >nul && echo Copied config.php
copy database.sql "%HTDOCS_PATH%\" >nul && echo Copied database.sql

echo.
echo Setting up database...
echo Open phpMyAdmin at: http://localhost/phpmyadmin
echo Click Import and select: %HTDOCS_PATH%\database.sql
echo Then click Go

echo.
echo Setup complete!
echo.
echo Next steps:
echo   1. Start XAMPP Control Panel
echo   2. Click "Start" for Apache and MySQL
echo   3. Open: http://localhost/ajtodolist/
echo.
echo Tips:
echo   - Press 'N' to quickly add a task
echo   - Press 'Escape' to close modals
echo   - Click moon icon for dark mode
echo.
pause
