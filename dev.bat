@echo off
rem Dev server with auto-reload. Requires MAMP running (Start Servers) and Node.js.
rem Opens http://localhost:3000 - press Ctrl+C to stop.
cd /d "%~dp0"

curl -s -o nul -m 3 http://localhost/roemahumara-web-live/
if errorlevel 1 (
    echo [!] MAMP belum jalan. Buka MAMP, klik "Start Servers", lalu jalankan dev.bat lagi.
    pause
    exit /b 1
)

call npx --yes browser-sync start --proxy "localhost/roemahumara-web-live" --files "**/*.php, assets/**/*"
pause
