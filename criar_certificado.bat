@echo off
echo ========================================
echo   CRIAR CERTIFICADO SSL
echo ========================================
echo.
echo Este script criara um certificado SSL auto-assinado
echo para uso local (controle-gastos.local)
echo.
pause

cd C:\xampp\apache\conf

echo.
echo Criando certificado...
echo.

openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout server.key -out server.crt -subj "/C=BR/ST=Estado/L=Cidade/O=Controle Gastos/CN=controle-gastos.local"

if exist server.crt (
    echo.
    echo ========================================
    echo   CERTIFICADO CRIADO COM SUCESSO!
    echo ========================================
    echo.
    echo Arquivos criados:
    echo - C:\xampp\apache\conf\server.crt
    echo - C:\xampp\apache\conf\server.key
    echo.
    echo Proximo passo: Configure o Apache (veja configurar_dominio_local.txt)
    echo.
) else (
    echo.
    echo ========================================
    echo   ERRO AO CRIAR CERTIFICADO
    echo ========================================
    echo.
    echo Verifique se o OpenSSL esta instalado
    echo ou se o caminho do XAMPP esta correto
    echo.
)

pause

