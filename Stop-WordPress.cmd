@echo off
setlocal
cd /d "%~dp0"
if exist ".dunnio-local\laragon-client.ini" (
    echo This site uses Laragon's shared Apache and MySQL services.
    echo Use Stop All in Laragon only when other projects can also be stopped.
    pause
    exit /b 0
)
python -I tools\local.py stop
if errorlevel 1 (
    pause
    exit /b 1
)
