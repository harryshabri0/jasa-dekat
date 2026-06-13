$php = "C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe"
$ini = Join-Path $PSScriptRoot "..\php.local.ini"
$artisan = Join-Path $PSScriptRoot "..\artisan"

& $php -c $ini $artisan @args

