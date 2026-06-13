$php = "C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe"
$ini = Join-Path $PSScriptRoot "..\php.local.ini"
$root = Resolve-Path (Join-Path $PSScriptRoot "..")

Set-Location $root
& $php -c $ini -S 127.0.0.1:8000 server.php
