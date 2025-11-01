# Script para verificar instalações necessárias
# Execute: .\verificar-instalacao.ps1

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "  Verificação de Instalações - BingoZen" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

$tudoOk = $true

# Verifica PHP
Write-Host "1. Verificando PHP..." -ForegroundColor Yellow
try {
    $phpVersion = php -v 2>&1 | Select-Object -First 1
    if ($phpVersion -match "PHP (\d+\.\d+)") {
        $version = $matches[1]
        $majorVersion = [int]($version.Split('.')[0])
        $minorVersion = [int]($version.Split('.')[1])
        
        if ($majorVersion -ge 8 -or ($majorVersion -eq 8 -and $minorVersion -ge 1)) {
            Write-Host "   ✓ PHP $version encontrado (OK)" -ForegroundColor Green
        } else {
            Write-Host "   ⚠ PHP $version encontrado (Requer PHP 8.1+)" -ForegroundColor Yellow
            $tudoOk = $false
        }
    } else {
        Write-Host "   ✗ PHP não encontrado" -ForegroundColor Red
        Write-Host "     → Instale XAMPP: https://www.apachefriends.org/" -ForegroundColor Gray
        $tudoOk = $false
    }
} catch {
    Write-Host "   ✗ PHP não encontrado" -ForegroundColor Red
    Write-Host "     → Instale XAMPP: https://www.apachefriends.org/" -ForegroundColor Gray
    $tudoOk = $false
}

# Verifica Composer
Write-Host ""
Write-Host "2. Verificando Composer..." -ForegroundColor Yellow
try {
    $composerVersion = composer --version 2>&1 | Select-Object -First 1
    if ($composerVersion -match "Composer") {
        Write-Host "   ✓ Composer encontrado: $composerVersion" -ForegroundColor Green
    } else {
        throw "Composer não encontrado"
    }
} catch {
    Write-Host "   ✗ Composer não encontrado" -ForegroundColor Red
    Write-Host "     → Instale: https://getcomposer.org/Composer-Setup.exe" -ForegroundColor Gray
    Write-Host "     → Ou execute: .\instalar-composer.ps1" -ForegroundColor Gray
    $tudoOk = $false
}

# Verifica MySQL (opcional - verifica se a porta está aberta)
Write-Host ""
Write-Host "3. Verificando MySQL..." -ForegroundColor Yellow
try {
    $mysqlVersion = mysql --version 2>&1
    if ($mysqlVersion -match "mysql") {
        Write-Host "   ✓ MySQL encontrado: $mysqlVersion" -ForegroundColor Green
    } else {
        Write-Host "   ⚠ MySQL CLI não encontrado no PATH (mas pode estar rodando)" -ForegroundColor Yellow
        Write-Host "     → Verifique se o MySQL está rodando no XAMPP" -ForegroundColor Gray
    }
} catch {
    Write-Host "   ⚠ MySQL CLI não encontrado" -ForegroundColor Yellow
    Write-Host "     → Use phpMyAdmin do XAMPP se necessário" -ForegroundColor Gray
}

# Verifica se está na pasta correta
Write-Host ""
Write-Host "4. Verificando pasta do projeto..." -ForegroundColor Yellow
if (Test-Path "composer.json") {
    Write-Host "   ✓ Arquivo composer.json encontrado" -ForegroundColor Green
} else {
    Write-Host "   ✗ Não está na pasta do projeto!" -ForegroundColor Red
    Write-Host "     → Execute: cd C:\Users\User\Desktop\bingo\bingozen" -ForegroundColor Gray
    $tudoOk = $false
}

# Resultado final
Write-Host ""
Write-Host "==========================================" -ForegroundColor Cyan
if ($tudoOk) {
    Write-Host "  ✓ TUDO PRONTO!" -ForegroundColor Green
    Write-Host ""
    Write-Host "Próximos passos:" -ForegroundColor Yellow
    Write-Host "  1. composer install" -ForegroundColor Cyan
    Write-Host "  2. Copy-Item .env.example .env" -ForegroundColor Cyan
    Write-Host "  3. Configure o arquivo .env" -ForegroundColor Cyan
    Write-Host "  4. php artisan key:generate" -ForegroundColor Cyan
    Write-Host "  5. php artisan migrate" -ForegroundColor Cyan
    Write-Host "  6. php artisan serve" -ForegroundColor Cyan
} else {
    Write-Host "  ⚠ FALTAM INSTALAÇÕES" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Para instalar:" -ForegroundColor Yellow
    Write-Host "  → Leia: SOLUCAO_RAPIDA.md" -ForegroundColor Cyan
    Write-Host "  → Ou execute: .\instalar-composer.ps1" -ForegroundColor Cyan
}
Write-Host "==========================================" -ForegroundColor Cyan

