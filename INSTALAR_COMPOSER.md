# 📦 Como Instalar o Composer no Windows

O Composer é necessário para instalar as dependências do projeto BingoZen.

## Opção 1: Instalação Automática (Recomendado)

1. Baixe o instalador do Composer:
   - Acesse: https://getcomposer.org/Composer-Setup.exe
   - Execute o arquivo baixado
   - Siga as instruções do instalador
   - O instalador vai detectar automaticamente o PHP

2. Verifique a instalação:
   - Abra um novo terminal (PowerShell ou CMD)
   - Execute: `composer --version`

## Opção 2: Instalação Manual

1. Baixe o arquivo `composer.phar`:
   - Acesse: https://getcomposer.org/download/
   - Baixe o arquivo `composer.phar`

2. Coloque o arquivo na pasta do projeto ou em uma pasta do PATH

3. Crie um arquivo `composer.bat` no mesmo local:
   ```batch
   @echo off
   php "%~dp0composer.phar" %*
   ```

## Opção 3: Usar PHP direto (sem Composer)

Se não conseguir instalar o Composer, você pode baixar as dependências manualmente:

1. Baixe o Laravel completo de: https://github.com/laravel/laravel
2. Copie as pastas `vendor` e `bootstrap` para o seu projeto

---

**Após instalar o Composer, volte para o GUIA_EXECUCAO.md**

