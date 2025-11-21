@echo off
echo ========================================
echo   ADICIONAR AO ARQUIVO HOSTS
echo ========================================
echo.
echo Este script adicionara controle-gastos.local
echo ao arquivo hosts do Windows
echo.
echo IMPORTANTE: Execute como ADMINISTRADOR!
echo.
pause

set HOSTS_FILE=C:\Windows\System32\drivers\etc\hosts
set HOST_ENTRY=127.0.0.1    controle-gastos.local

echo.
echo Verificando se ja existe...
findstr /C:"controle-gastos.local" "%HOSTS_FILE%" >nul
if %errorlevel% equ 0 (
    echo.
    echo Entrada ja existe no arquivo hosts!
    echo.
    pause
    exit
)

echo.
echo Adicionando entrada ao arquivo hosts...
echo.

echo %HOST_ENTRY% >> "%HOSTS_FILE%"

if %errorlevel% equ 0 (
    echo.
    echo ========================================
    echo   ADICIONADO COM SUCESSO!
    echo ========================================
    echo.
    echo Arquivo hosts atualizado!
    echo.
    echo Agora voce pode acessar:
    echo http://controle-gastos.local/controle_gastos_project/app-mobile.html
    echo.
) else (
    echo.
    echo ========================================
    echo   ERRO!
    echo ========================================
    echo.
    echo Execute este arquivo como ADMINISTRADOR!
    echo Clique com botao direito > Executar como administrador
    echo.
)

pause

