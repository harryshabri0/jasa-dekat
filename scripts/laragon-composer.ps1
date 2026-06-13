$php = "C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe"
$ini = Join-Path $PSScriptRoot "..\php.local.ini"
$composer = "C:\laragon\bin\composer\composer.phar"
$composerHome = Join-Path $PSScriptRoot "..\.composer-home"
$composerCache = Join-Path $PSScriptRoot "..\.composer-cache"

New-Item -ItemType Directory -Force -Path $composerHome, $composerCache | Out-Null
$env:COMPOSER_HOME = (Resolve-Path $composerHome).Path
$env:COMPOSER_CACHE_DIR = (Resolve-Path $composerCache).Path
$env:COMPOSER_IPRESOLVE = "4"

& $php -c $ini $composer @args

