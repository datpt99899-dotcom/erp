@echo off
chcp 65001 >nul
setlocal
cd /d "%~dp0"
title Loc Viet ERP

rem === Tim XAMPP ===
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
  echo Khong tim thay XAMPP. Hay tai va cai XAMPP tu apachefriends.org roi chay lai.
  pause
  exit /b 1
)
set "PHP=%XAMPP%\php\php.exe"
set "PORT=8080"

rem === Bat MySQL neu chua chay ===
netstat -ano | findstr /R /C:":3306 .*LISTENING" >nul
if errorlevel 1 (
  echo Dang bat MySQL...
  start "" /min "%XAMPP%\mysql\bin\mysqld.exe" --defaults-file="%XAMPP%\mysql\bin\my.ini" --standalone
  set /a n=0
  goto cho
)
goto mysql_ok
:cho
netstat -ano | findstr /R /C:":3306 .*LISTENING" >nul && goto mysql_ok
set /a n+=1
if %n% geq 40 (
  echo Khong bat duoc MySQL. Hay mo XAMPP Control Panel, bam Start o dong MySQL va xem loi.
  pause
  exit /b 1
)
timeout /t 1 >nul
goto cho

:mysql_ok
echo MySQL da san sang.

rem === Neu may chu web da chay thi chi mo trinh duyet ===
netstat -ano | findstr /R /C:":%PORT% .*LISTENING" >nul
if not errorlevel 1 (
  start "" "http://localhost:%PORT%/"
  exit /b 0
)

echo.
echo ==============================================
echo   Loc Viet ERP dang chay tai http://localhost:%PORT%/
echo   Dong cua so nay de TAT he thong.
echo ==============================================
echo.
start "" "http://localhost:%PORT%/"
"%PHP%" -S 127.0.0.1:%PORT% -t public public\index.php
pause
