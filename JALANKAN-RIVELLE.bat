@echo off
setlocal
pushd "%~dp0"
set "RIVELLE_PHP=C:\xampp\php\php.exe"
if exist "%RIVELLE_PHP%" goto run
where php.exe >nul 2>nul
if errorlevel 1 goto missing
set "RIVELLE_PHP=php.exe"

:run
echo Adidus La Dadas - server pengembangan
echo Buka http://localhost:8000/
echo Tekan Ctrl+C untuk menghentikan server.
echo.
"%RIVELLE_PHP%" -S localhost:8000 router.php
set "RIVELLE_EXIT=%errorlevel%"
popd
if not "%RIVELLE_EXIT%"=="0" pause
exit /b %RIVELLE_EXIT%

:missing
echo PHP tidak ditemukan. Pasang XAMPP di C:\xampp atau tambahkan php.exe ke PATH.
popd
pause
exit /b 1
