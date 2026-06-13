$root = Resolve-Path (Join-Path $PSScriptRoot "..")
$mysql = "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe"

Set-Location $root

& "$PSScriptRoot\laragon-composer.ps1" install --prefer-dist
& $mysql -uroot -e "CREATE DATABASE IF NOT EXISTS jasadekat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if (-not (Test-Path ".env")) {
  Copy-Item ".env.example" ".env"
}

& "$PSScriptRoot\laragon-artisan.ps1" key:generate
& "$PSScriptRoot\laragon-artisan.ps1" migrate:fresh --seed
& "$PSScriptRoot\laragon-artisan.ps1" storage:link

Write-Output "JasaDekat siap. Jalankan: powershell -ExecutionPolicy Bypass -File scripts\laragon-serve.ps1"

