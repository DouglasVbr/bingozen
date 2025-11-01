@echo off
echo ========================================
echo   BINGOZEN - Iniciando Projeto
echo ========================================
echo.

echo [1/7] Verificando Composer...
if not exist "vendor" (
    echo Instalando dependencias...
    composer install
) else (
    echo Dependencias ja instaladas.
)
echo.

echo [2/7] Verificando arquivo .env...
if not exist ".env" (
    echo Copiando .env.example para .env...
    copy .env.example .env
    echo.
    echo ATENCAO: Configure o arquivo .env com suas credenciais do MySQL!
    echo Abra o arquivo .env e configure:
    echo   - DB_DATABASE=bingozen
    echo   - DB_USERNAME=seu_usuario
    echo   - DB_PASSWORD=sua_senha
    echo.
    pause
) else (
    echo Arquivo .env encontrado.
)
echo.

echo [3/7] Gerando chave da aplicacao...
php artisan key:generate
echo.

echo [4/7] Executando migracoes...
echo CERTIFIQUE-SE DE TER CRIADO O BANCO DE DADOS 'bingozen' NO MySQL!
php artisan migrate
echo.

echo [5/7] Criando link simbolico para storage...
php artisan storage:link
echo.

echo ========================================
echo   CONCLUIDO!
echo ========================================
echo.
echo Agora execute: php artisan serve
echo E acesse: http://localhost:8000
echo.
pause

