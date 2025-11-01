# Verificacao rapida de instalacoes
Write-Host "Verificando instalacoes..." -ForegroundColor Yellow
Write-Host ""

# Verifica PHP
Write-Host "1. PHP:" -ForegroundColor Cyan
try {
    $php = php -v 2>&1 | Select-Object -First 1
    if ($php -match "PHP") {
        Write-Host "   OK - $php" -ForegroundColor Green
    } else {
        Write-Host "   FALTANDO - Instale XAMPP" -ForegroundColor Red
        Write-Host "   https://www.apachefriends.org/" -ForegroundColor Gray
    }
} catch {
    Write-Host "   FALTANDO - Instale XAMPP" -ForegroundColor Red
    Write-Host "   https://www.apachefriends.org/" -ForegroundColor Gray
}

# Verifica Composer
Write-Host ""
Write-Host "2. Composer:" -ForegroundColor Cyan
try {
    $comp = composer --version 2>&1 | Select-Object -First 1
    if ($comp -match "Composer") {
        Write-Host "   OK - $comp" -ForegroundColor Green
    } else {
        Write-Host "   FALTANDO - Baixe o instalador" -ForegroundColor Red
        Write-Host "   https://getcomposer.org/Composer-Setup.exe" -ForegroundColor Gray
    }
} catch {
    Write-Host "   FALTANDO - Baixe o instalador" -ForegroundColor Red
    Write-Host "   https://getcomposer.org/Composer-Setup.exe" -ForegroundColor Gray
}

Write-Host ""
Write-Host "Se algo estiver faltando, leia: SOLUCAO_RAPIDA.md" -ForegroundColor Yellow

