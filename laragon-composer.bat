@echo off
cd /d "%~dp0"
set COMPOSER_HOME=%~dp0.composer-home
set COMPOSER_CACHE_DIR=%~dp0.composer-cache
set COMPOSER_IPRESOLVE=4
if not exist "%COMPOSER_HOME%" mkdir "%COMPOSER_HOME%"
if not exist "%COMPOSER_CACHE_DIR%" mkdir "%COMPOSER_CACHE_DIR%"
"C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe" -c "%~dp0php.local.ini" "C:\laragon\bin\composer\composer.phar" %*

