# 🪟 Instalação Completa - Windows (PHP + Composer + MySQL)

Guia para instalar tudo necessário no Windows.

## 📥 PASSO 1: Instalar PHP

### Opção A: Usando XAMPP (Recomendado - Mais Fácil)

1. **Baixe o XAMPP:**
   - Acesse: https://www.apachefriends.org/download.html
   - Baixe a versão com PHP 8.1+ (XAMPP 8.2+)

2. **Instale o XAMPP:**
   - Execute o instalador
   - Instale em `C:\xampp` (padrão)
   - Marque: Apache, MySQL, PHP

3. **Adicione PHP ao PATH:**
   - Pressione `Win + R`
   - Digite: `sysdm.cpl`
   - Vá em "Avançado" → "Variáveis de Ambiente"
   - Em "Variáveis do sistema", encontre "Path"
   - Clique em "Editar"
   - Clique em "Novo"
   - Adicione: `C:\xampp\php`
   - Clique em "OK" em todas as janelas

4. **Teste:**
   - Feche todos os terminais
   - Abra um NOVO terminal (PowerShell ou Git Bash)
   - Execute: `php -v`
   - Deve mostrar a versão do PHP

### Opção B: PHP Manual

1. **Baixe PHP:**
   - Acesse: https://windows.php.net/download/
   - Baixe "VS16 x64 Non Thread Safe" (ZIP)

2. **Extraia:**
   - Extraia para `C:\php`

3. **Configure:**
   - Renomeie `php.ini-development` para `php.ini`
   - Adicione ao PATH (mesmo processo do XAMPP, mas use `C:\php`)

---

## 📦 PASSO 2: Instalar Composer

### Método Automático (Recomendado)

1. **Baixe o instalador:**
   - Acesse: https://getcomposer.org/Composer-Setup.exe
   - Execute o arquivo

2. **Siga o assistente:**
   - Ele detectará o PHP automaticamente
   - Se não detectar, aponte para: `C:\xampp\php\php.exe`
   - Complete a instalação

3. **Teste:**
   - Feche todos os terminais
   - Abra um NOVO terminal
   - Execute: `composer --version`
   - Deve mostrar a versão do Composer

### Método Manual (Alternativa)

Se o instalador não funcionar:

1. **Baixe composer.phar:**
   ```bash
   cd C:\
   php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
   php composer-setup.php
   php -r "unlink('composer-setup.php');"
   ```

2. **Renomeie:**
   ```bash
   move composer.phar C:\composer.phar
   ```

3. **Crie composer.bat em C:\:**
   ```batch
   @echo off
   php C:\composer.phar %*
   ```

4. **Adicione C:\ ao PATH** (mesmo processo do PHP)

---

## 🗄️ PASSO 3: Instalar MySQL

### Opção A: Usando XAMPP (Já vem com MySQL)

Se instalou o XAMPP, o MySQL já está incluído!

1. **Inicie o MySQL:**
   - Abra o XAMPP Control Panel
   - Clique em "Start" no MySQL

2. **Defina senha do root (opcional):**
   - Acesse: http://localhost/phpmyadmin
   - Vá em "Conta de usuário"
   - Edite o usuário "root"
   - Defina uma senha
   - Anote a senha!

### Opção B: MySQL Standalone

1. **Baixe MySQL:**
   - Acesse: https://dev.mysql.com/downloads/installer/
   - Baixe "MySQL Installer for Windows"

2. **Instale:**
   - Execute o instalador
   - Escolha "Developer Default"
   - Complete a instalação
   - Anote a senha do root que você criar

---

## ✅ PASSO 4: Verificar Instalações

Abra um NOVO terminal (PowerShell ou Git Bash) e execute:

```bash
php -v          # Deve mostrar versão do PHP 8.1+
composer --version  # Deve mostrar versão do Composer
mysql --version     # Deve mostrar versão do MySQL (opcional)
```

---

## 🚀 PASSO 5: Agora Execute o BingoZen

Após instalar tudo:

1. **Navegue até a pasta do projeto:**
   ```bash
   cd C:\Users\User\Desktop\bingo\bingozen
   ```

2. **Instale dependências:**
   ```bash
   composer install
   ```

3. **Crie o .env:**
   ```bash
   # PowerShell
   Copy-Item .env.example .env
   
   # Git Bash
   cp .env.example .env
   ```

4. **Configure o .env:**
   - Abra `.env` no Bloco de Notas
   - Configure:
     ```
     DB_USERNAME=root
     DB_PASSWORD=sua_senha_do_mysql
     ```

5. **Crie o banco:**
   - Abra phpMyAdmin: http://localhost/phpmyadmin
   - Clique em "Novo" → Nome: `bingozen` → Criar

6. **Execute comandos:**
   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

7. **Acesse:** http://localhost:8000

---

## 🆘 Problemas Comuns

### "php não é reconhecido"
→ Adicione PHP ao PATH ou reinstale o XAMPP

### "composer não é reconhecido"
→ Reinstale o Composer ou use o método manual

### "mysql não é reconhecido"
→ Use phpMyAdmin do XAMPP ou adicione MySQL ao PATH

### Erro de porta 3306 ocupada
→ Pare outros serviços MySQL ou mude a porta no XAMPP

### Erro de extensões PHP
→ Edite `php.ini` e descomente:
   - extension=mysqli
   - extension=pdo_mysql
   - extension=openssl
   - extension=mbstring

---

## 📚 Links Úteis

- XAMPP: https://www.apachefriends.org/
- Composer: https://getcomposer.org/
- PHP: https://windows.php.net/
- MySQL: https://dev.mysql.com/downloads/

---

**Após instalar tudo, volte para EXECUTAR_AGORA.md!**

