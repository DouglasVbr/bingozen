# Script para instalar Composer no Windows
# Execute: Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
# Depois: .\instalar-composer.ps1

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "  Instalador de Composer para Windows" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Verifica se PHP está instalado
Write-Host "Verificando PHP..." -ForegroundColor Yellow
try {
    $phpVersion = php -v 2>&1 | Select-Object -First 1
    if ($phpVersion -match "PHP") {
        Write-Host "✓ PHP encontrado: $phpVersion" -ForegroundColor Green
    } else {
        throw "PHP não encontrado"
    }
} catch {
    Write-Host "✗ PHP não está instalado ou não está no PATH" -ForegroundColor Red
    Write-Host ""
    Write-Host "SOLUÇÃO:" -ForegroundColor Yellow
    Write-Host "1. Instale o XAMPP: https://www.apachefriends.org/download.html" -ForegroundColor White
    Write-Host "2. Adicione C:\xampp\php ao PATH do Windows" -ForegroundColor White
    Write-Host "3. Feche e reabra este terminal" -ForegroundColor White
    Write-Host ""
    Write-Host "Pressione qualquer tecla para abrir o site do XAMPP..." -ForegroundColor Cyan
    $null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
    Start-Process "https://www.apachefriends.org/download.html"
    exit
}

# Verifica se Composer já está instalado
Write-Host ""
Write-Host "Verificando Composer..." -ForegroundColor Yellow
try {
    $composerVersion = composer --version 2>&1
    if ($composerVersion -match "Composer version") {
        Write-Host "✓ Composer já está instalado!" -ForegroundColor Green
        Write-Host $composerVersion -ForegroundColor White
        Write-Host ""
        Write-Host "Pressione qualquer tecla para sair..." -ForegroundColor Cyan
        $null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
        exit
    }
} catch {
    Write-Host "✗ Composer não está instalado" -ForegroundColor Red
}

# Opções de instalação
Write-Host ""
Write-Host "Escolha o método de instalação:" -ForegroundColor Yellow
Write-Host ""
Write-Host "1. Instalador Automático (Recomendado)" -ForegroundColor Cyan
Write-Host "   - Baixa e executa o instalador oficial" -ForegroundColor Gray
Write-Host ""
Write-Host "2. Instalação Manual" -ForegroundColor Cyan
Write-Host "   - Baixa composer.phar manualmente" -ForegroundColor Gray
Write-Host ""
Write-Host "3. Abrir site oficial" -ForegroundColor Cyan
Write-Host "   - Acessa getcomposer.org no navegador" -ForegroundColor Gray
Write-Host ""

$opcao = Read-Host "Digite o número da opção (1, 2 ou 3)"

switch ($opcao) {
    "1" {
        Write-Host ""
        Write-Host "Baixando instalador do Composer..." -ForegroundColor Yellow
        $installerUrl = "https://getcomposer.org/Composer-Setup.exe"
        $installerPath = "$env:TEMP\Composer-Setup.exe"
        
        try {
            Invoke-WebRequest -Uri $installerUrl -OutFile $installerPath
            Write-Host "✓ Instalador baixado com sucesso!" -ForegroundColor Green
            Write-Host ""
            Write-Host "Iniciando instalador..." -ForegroundColor Yellow
            Start-Process $installerPath
            Write-Host ""
            Write-Host "Siga as instruções do instalador." -ForegroundColor Cyan
            Write-Host "IMPORTANTE: Feche e reabra o terminal após a instalação!" -ForegroundColor Yellow
        } catch {
            Write-Host "✗ Erro ao baixar instalador" -ForegroundColor Red
            Write-Host "Abra manualmente: $installerUrl" -ForegroundColor Yellow
            Start-Process $installerUrl
        }
    }
    "2" {
        Write-Host ""
        Write-Host "Instalação Manual:" -ForegroundColor Yellow
        Write-Host "1. Baixe composer.phar de: https://getcomposer.org/download/" -ForegroundColor White
        Write-Host "2. Coloque em C:\composer.phar" -ForegroundColor White
        Write-Host "3. Crie C:\composer.bat com o conteúdo:" -ForegroundColor White
        Write-Host '   @echo off' -ForegroundColor Gray
        Write-Host '   php C:\composer.phar %*' -ForegroundColor Gray
        Write-Host "4. Adicione C:\ ao PATH do Windows" -ForegroundColor White
        Write-Host ""
        Write-Host "Abrindo site de download..." -ForegroundColor Cyan
        Start-Process "https://getcomposer.org/download/"
    }
    "3" {
        Write-Host ""
        Write-Host "Abrindo site oficial do Composer..." -ForegroundColor Cyan
        Start-Process "https://getcomposer.org/"
    }
    default {
        Write-Host "Opção inválida!" -ForegroundColor Red
    }
}

Write-Host ""
Write-Host "Após instalar, feche e reabra o terminal!" -ForegroundColor Yellow
Write-Host "Depois execute: composer --version" -ForegroundColor Cyan
Write-Host ""
Write-Host "Pressione qualquer tecla para sair..." -ForegroundColor Gray
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")

