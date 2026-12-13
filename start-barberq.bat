@echo off
start "Laravel Server" cmd /k "php artisan serve --port=8000"
timeout /t 2 /nobreak >nul
start "Cloudflare Tunnel" cmd /k "cloudflared tunnel run --url http://127.0.0.1:8000 barberq"