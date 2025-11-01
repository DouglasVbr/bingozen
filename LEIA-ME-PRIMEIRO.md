# 📖 LEIA-ME PRIMEIRO - BingoZen

## 🚨 Situação Atual

Você está tentando executar `composer install`, mas o **Composer não está instalado** no seu sistema Windows.

## ✅ O QUE FAZER AGORA

### Opção 1: Script Automático (Mais Fácil)

1. **No PowerShell, execute:**
   ```powershell
   Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
   ```
   (Permite executar scripts PowerShell)

2. **Execute o verificador:**
   ```powershell
   .\verificar-instalacao.ps1
   ```
   Este script vai verificar o que está faltando.

3. **Se faltar Composer, execute:**
   ```powershell
   .\instalar-composer.ps1
   ```
   Este script vai ajudar a instalar o Composer.

### Opção 2: Instalação Manual Rápida

#### Passo 1: Instalar XAMPP (PHP + MySQL)
1. Baixe: https://www.apachefriends.org/download.html
2. Instale (versão com PHP 8.1+)
3. Adicione ao PATH:
   - Pressione `Win + R`
   - Digite: `sysdm.cpl`
   - Variáveis de Ambiente → Path → Editar → Novo
   - Adicione: `C:\xampp\php`
   - OK em todas as janelas
   - **FECHE E REABRA** o terminal

#### Passo 2: Instalar Composer
1. Baixe: https://getcomposer.org/Composer-Setup.exe
2. Execute o instalador
3. Se pedir PHP, aponte para: `C:\xampp\php\php.exe`
4. Complete a instalação
5. **FECHE E REABRA** o terminal

#### Passo 3: Testar
```powershell
php -v
composer --version
```

Se ambos funcionarem, você está pronto!

#### Passo 4: Executar o BingoZen
```powershell
composer install
Copy-Item .env.example .env
# Edite .env e configure banco de dados
php artisan key:generate
php artisan migrate
php artisan serve
```

---

## 📚 Arquivos de Ajuda Disponíveis

1. **SOLUCAO_RAPIDA.md** ← Comece aqui! Método mais rápido
2. **INSTALACAO_WINDOWS.md** ← Guia completo detalhado
3. **COMECE_AQUI.txt** ← Resumo visual
4. **EXECUTAR_AGORA.md** ← Para quando já tiver tudo instalado

---

## 🆘 Precisa de Ajuda?

- Leia **SOLUCAO_RAPIDA.md** primeiro
- Execute os scripts PowerShell fornecidos
- Siga as instruções passo a passo

---

**Boa sorte! 🎲**

