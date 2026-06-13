@echo off
cd /d "%~dp0"
"C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe" -c "%~dp0php.local.ini" -S 127.0.0.1:8000 server.php
