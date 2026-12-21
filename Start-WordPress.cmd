@echo off
setlocal
cd /d "%~dp0"
if exist ".dunnio-local\laragon-client.ini" (
    python -I tools\laragon.py
    if errorlevel 1 (
        pause
        exit /b 1
    )
    if /i not "%~1"=="--no-browser" start "" "http://vestonduynguyen-redesign-web-local.test/"
    exit /b 0
)
python -I tools\local.py start
if errorlevel 1 (
    pause
    exit /b 1
)
if /i not "%~1"=="--no-browser" start "" "http://127.0.0.1:8090/"
