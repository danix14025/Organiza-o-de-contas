@echo off
echo ========================================
echo   DESCOBRIR IP DO COMPUTADOR
echo ========================================
echo.
echo Procurando seu endereco IP...
echo.
ipconfig | findstr /i "IPv4"
echo.
echo ========================================
echo Use este IP para acessar no celular:
echo http://[IP_ACIMA]/controle_gastos_project/app.html
echo ========================================
echo.
pause



