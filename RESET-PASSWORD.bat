@echo off
cd /d "%~dp0"
"php\php.exe" -n -d "extension_dir=%CD%\php\ext" -d extension=sqlite3 reset-password.php
pause
