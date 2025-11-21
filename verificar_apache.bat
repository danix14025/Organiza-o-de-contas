@echo off
echo ========================================
echo   VERIFICAR CONFIGURACAO APACHE
echo ========================================
echo.

set HTTPD_CONF=C:\xampp\apache\conf\httpd.conf

if not exist "%HTTPD_CONF%" (
    echo [ERRO] Arquivo httpd.conf nao encontrado!
    echo Verifique se o XAMPP esta instalado em C:\xampp
    pause
    exit
)

echo Verificando configuracao do Apache...
echo.

findstr /C:"Listen 80" "%HTTPD_CONF%" >nul
if %errorlevel% equ 0 (
    echo [OK] Apache configurado para escutar na porta 80
) else (
    echo [AVISO] Nao encontrou "Listen 80"
    echo Verificando outras configuracoes...
    findstr /C:"Listen" "%HTTPD_CONF%"
)

echo.
echo ========================================
echo   VERIFICANDO VIRTUAL HOSTS
echo ========================================
echo.

set VHOSTS_FILE=C:\xampp\apache\conf\extra\httpd-vhosts.conf

if exist "%VHOSTS_FILE%" (
    echo Arquivo de virtual hosts encontrado
    findstr /C:"controle-gastos" "%VHOSTS_FILE%" >nul
    if %errorlevel% equ 0 (
        echo [OK] Virtual host configurado
    ) else (
        echo [INFO] Virtual host nao configurado (opcional)
    )
) else (
    echo [INFO] Arquivo de virtual hosts nao encontrado (opcional)
)

echo.
echo ========================================
echo   INSTRUCOES
echo ========================================
echo.
echo 1. Certifique-se que o XAMPP esta rodando
echo 2. Apache deve estar "Running" (verde)
echo 3. Teste no navegador: http://localhost/controle_gastos_project/app-mobile.html
echo 4. Se funcionar, use o IP no celular
echo.
pause

