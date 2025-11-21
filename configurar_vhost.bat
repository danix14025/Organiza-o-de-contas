@echo off
echo ========================================
echo   CONFIGURAR VIRTUAL HOST
echo ========================================
echo.
echo Este script configurara o Apache para usar
echo controle-gastos.local ao inves de IP
echo.
pause

set VHOST_FILE=C:\xampp\apache\conf\extra\httpd-vhosts.conf
set PROJECT_PATH=C:/xampp/htdocs/controle_gastos_project

echo.
echo Adicionando configuracao ao httpd-vhosts.conf...
echo.

(
echo.
echo # Controle de Gastos - Virtual Host
echo ^<VirtualHost *:80^>
echo     ServerName controle-gastos.local
echo     DocumentRoot "%PROJECT_PATH%"
echo     ^<Directory "%PROJECT_PATH%"^>
echo         Options Indexes FollowSymLinks
echo         AllowOverride All
echo         Require all granted
echo     ^</Directory^>
echo ^</VirtualHost^>
) >> "%VHOST_FILE%"

echo.
echo ========================================
echo   CONFIGURACAO ADICIONADA!
echo ========================================
echo.
echo Arquivo modificado: %VHOST_FILE%
echo.
echo Proximo passo:
echo 1. Adicione ao arquivo hosts: 127.0.0.1 controle-gastos.local
echo 2. Reinicie o Apache no XAMPP
echo.
pause

