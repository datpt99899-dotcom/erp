@echo off
chcp 65001 >nul
setlocal
cd /d "%~dp0"
title Nap du lieu mau Loc Viet ERP
set "PHP="
for %%D in (C D E F G) do if exist "%%D:\xampp\php\php.exe" if not defined PHP set "PHP=%%D:\xampp\php\php.exe"
for %%D in (C D E F G) do for %%P in ("php" "php\php" "xampp\php" "Program Files\xampp\php" "Apps\xampp\php") do if exist "%%D:\%%~P\php.exe" if not defined PHP set "PHP=%%D:\%%~P\php.exe"
if not defined PHP (
  where php >nul 2>nul && set "PHP=php"
)
if not defined PHP (
  echo Khong tim thay PHP. Hay mo cmd trong thu muc XAMPP\php roi chay: php "%~dp0tien_ich\nap_csdl_mau.php"
  pause
  exit /b 1
)
"%PHP%" "%~dp0tien_ich\nap_csdl_mau.php"
pause
