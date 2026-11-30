@echo off
set "HERD_PHP=C:\Users\ISMAHANI\.config\herd-lite\bin\php.exe"
if exist "%HERD_PHP%" (
    "%HERD_PHP%" "%~dp0artisan" %*
) else (
    php "%~dp0artisan" %*
)
