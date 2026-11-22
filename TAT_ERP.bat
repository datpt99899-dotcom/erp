@echo off
setlocal
set "XAMPP="
for %%D in (C D E F G) do if exist "%%D:\xampp\php\php.exe" if not defined XAMPP set "XAMPP=%%D:\xampp"
for %%D in (C D E F G) do for %%P in ("xampp" "Program Files\xampp" "Program Files (x86)\xampp" "Apps\xampp") do if exist "%%D:\%%~P\php\php.exe" if not defined XAMPP set "XAMPP=%%D:\%%~P"
if not defined XAMPP (
  echo Khong tu tim thay XAMPP.
  echo Neu da cai XAMPP, hay go duong dan thu muc XAMPP ^(vi du C:\xampp^) roi bam Enter.
  set /p "XAMPP=Duong dan XAMPP: "
)
if defined XAMPP if not exist "%XAMPP%\php\php.exe" set "XAMPP="
if not defined XAMPP (
  echo Khong tim thay XAMPP.
  pause
  exit /b 1
)
echo Dang tat MySQL (du lieu duoc luu an toan)...
"%XAMPP%\mysql\bin\mysqladmin.exe" -u root shutdown
echo Xong. Hay dong cua so "Loc Viet ERP" neu con mo.
pause
