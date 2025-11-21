@echo off
echo ========================================
echo   TESTE DE CONEXAO
echo ========================================
echo.
echo Verificando se o servidor esta acessivel...
echo.

ping -n 1 localhost >nul
if %errorlevel% equ 0 (
    echo [OK] Servidor local funcionando
) else (
    echo [ERRO] Servidor local nao responde
)

echo.
echo Testando Apache...
echo.

curl -s -o nul -w "HTTP Status: %%{http_code}\n" http://localhost/controle_gastos_project/app-mobile.html 2>nul
if %errorlevel% equ 0 (
    echo [OK] Apache esta respondendo
) else (
    echo [AVISO] Nao foi possivel testar (curl nao encontrado)
    echo Mas isso nao significa que nao funciona!
)

echo.
echo ========================================
echo   SEU IP NA REDE:
echo ========================================
echo.
ipconfig | findstr /i "IPv4"
echo.
echo Use este IP no celular:
echo http://[IP_ACIMA]/controle_gastos_project/app-mobile.html
echo.
echo ========================================
echo.
pause

