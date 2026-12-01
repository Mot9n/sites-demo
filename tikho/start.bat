@echo off
chcp 65001 >nul
cd /d "%~dp0"

where php >nul 2>nul
if errorlevel 1 (
  echo.
  echo PHP не найден в PATH.
  echo Установите PHP 8: winget install PHP.PHP.8.4
  echo После установки закройте и откройте терминал заново.
  echo.
  pause
  exit /b 1
)

start "" http://localhost:8098/
php -S localhost:8098 -t "%~dp0"
