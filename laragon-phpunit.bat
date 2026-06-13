@echo off
cd /d "%~dp0"
set PHP_EXE=C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe
"%PHP_EXE%" -c "%~dp0php.local.ini" -r "try { $pdo = new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', ''); $pdo->exec('CREATE DATABASE IF NOT EXISTS jasadekat_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'); } catch (Throwable $e) { fwrite(STDERR, $e->getMessage().PHP_EOL); exit(1); }"
"%PHP_EXE%" -c "%~dp0php.local.ini" "vendor\phpunit\phpunit\phpunit" %*
