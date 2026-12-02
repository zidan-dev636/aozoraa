@echo off
cd /d "%~dp0"
if not exist "php\php.exe" (
 echo Masukkan PHP Portable ke folder php terlebih dahulu.
 pause
 exit /b 1
)
"php\php.exe" -n scripts\admin-password.php
pause
