@echo off
setlocal
cd /d "%~dp0"
set "PHP="
for %%D in (C D E F G) do for %%P in ("xampp" "php" "Program Files\xampp" "Apps\xampp") do if exist "%%D:\%%~P\php.exe" if not defined PHP set "PHP=%%D:\%%~P\php.exe"
for %%D in (C D E F G) do for %%P in ("xampp" "Program Files\xampp" "Apps\xampp") do if exist "%%D:\%%~P\php\php.exe" if not defined PHP set "PHP=%%D:\%%~P\php\php.exe"
if defined PHP_EXE set "PHP=%PHP_EXE%"
if not defined PHP (
  echo Khong tim thay php.exe. Dat bien PHP_EXE hoac sua tep nay.
  exit /b 1
)
"%PHP%" tien_ich\sao_luu_tu_dong.php ep
