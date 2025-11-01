# ⚡ Solução Rápida - Instalar Tudo de Uma Vez

## 🎯 Para Usuários Windows - Método Mais Simples

### 1. Instale o XAMPP (Inclui PHP + MySQL)
```
1. Acesse: https://www.apachefriends.org/download.html
2. Baixe XAMPP (versão com PHP 8.1+)
3. Execute o instalador
4. Marque: Apache, MySQL, PHP
5. Instale em C:\xampp
```

### 2. Adicione PHP ao PATH
```
1. Pressione Win + R
2. Digite: sysdm.cpl
3. Vá em "Avançado" → "Variáveis de Ambiente"
4. Em "Variáveis do sistema", clique em "Path" → "Editar"
5. Clique "Novo" → Adicione: C:\xampp\php
6. OK em todas as janelas
7. FECHE todos os terminais
8. Abra um NOVO terminal
```

### 3. Instale o Composer
```
1. Baixe: https://getcomposer.org/Composer-Setup.exe
2. Execute o instalador
3. Se pedir PHP, aponte para: C:\xampp\php\php.exe
4. Complete a instalação
5. FECHE todos os terminais
6. Abra um NOVO terminal
```

### 4. Teste as Instalações
```bash
php -v
composer --version
```

### 5. Inicie o MySQL
```
1. Abra "XAMPP Control Panel"
2. Clique "Start" no MySQL
```

### 6. Agora Execute o BingoZen
```bash
cd C:\Users\User\Desktop\bingo\bingozen

# Instalar dependências
composer install

# Criar .env (PowerShell)
Copy-Item .env.example .env

# Editar .env e configurar banco de dados
# DB_USERNAME=root
# DB_PASSWORD= (vazio se não definiu senha)

# Criar banco no phpMyAdmin: http://localhost/phpmyadmin
# Nome: bingozen

# Executar comandos
php artisan key:generate
php artisan migrate
php artisan serve
```

### 7. Acesse
```
http://localhost:8000
```

---

## ⚠️ IMPORTANTE

- **SEMPRE feche e abra um NOVO terminal** após instalar PHP/Composer
- O PATH precisa ser configurado corretamente
- Use o XAMPP Control Panel para iniciar MySQL quando precisar

---

**Pronto! Seu BingoZen está rodando!** 🎉

