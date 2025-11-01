# 🚀 Guia de Execução - BingoZen

Guia passo a passo para executar o projeto BingoZen.

## 📋 Pré-requisitos

Antes de começar, verifique se você tem instalado:

1. **PHP 8.1 ou superior**
   ```bash
   php -v
   ```
   - Extensões necessárias: PDO, OpenSSL, Mbstring, Tokenizer, XML, Ctype, JSON

2. **Composer**
   ```bash
   composer --version
   ```
   - Baixar em: https://getcomposer.org/

3. **MySQL ou MariaDB**
   ```bash
   mysql --version
   ```

4. **Servidor Web** (Opcional - podemos usar o servidor built-in do PHP)

---

## 🔧 Passo a Passo

### Passo 1: Instalar Dependências do Composer

Abra o terminal na pasta do projeto e execute:

```bash
composer install
```

Este comando instalará todas as dependências do Laravel e pacotes necessários.

**⏱️ Tempo estimado:** 2-5 minutos

---

### Passo 2: Configurar Arquivo de Ambiente

Copie o arquivo de exemplo:

```bash
copy .env.example .env
```

**No Windows PowerShell:**
```powershell
Copy-Item .env.example .env
```

**No Linux/Mac:**
```bash
cp .env.example .env
```

---

### Passo 3: Editar Configurações do Banco de Dados

Abra o arquivo `.env` em um editor de texto e configure:

```env
APP_NAME=BingoZen
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bingozen
DB_USERNAME=root
DB_PASSWORD=sua_senha_aqui
```

**Substitua:**
- `DB_DATABASE` pelo nome do seu banco (ou crie um chamado `bingozen`)
- `DB_USERNAME` pelo seu usuário do MySQL
- `DB_PASSWORD` pela sua senha do MySQL

---

### Passo 4: Criar Banco de Dados

Conecte ao MySQL e crie o banco:

```sql
CREATE DATABASE bingozen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Ou pelo terminal:**
```bash
mysql -u root -p
```

Depois execute:
```sql
CREATE DATABASE bingozen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

---

### Passo 5: Gerar Chave da Aplicação

```bash
php artisan key:generate
```

---

### Passo 6: Executar Migrações

Crie todas as tabelas no banco de dados:

```bash
php artisan migrate
```

Isso criará as tabelas:
- `users` - Usuários
- `games` - Jogos/Partidas
- `bingo_cards` - Cartelas
- `transactions` - Transações
- `prizes` - Prêmios
- `messages` - Mensagens do chat

---

### Passo 7: Criar Link Simbólico para Storage (Opcional)

Para permitir upload de arquivos (avatars):

```bash
php artisan storage:link
```

**Nota:** No Windows, pode dar erro. Se acontecer, ignore este passo.

---

### Passo 8: Iniciar Servidor de Desenvolvimento

```bash
php artisan serve
```

O servidor será iniciado em: **http://localhost:8000**

---

## 🎮 Testando o Sistema

### 1. Acessar o Site

Abra o navegador em: `http://localhost:8000`

### 2. Criar uma Conta

- Clique em "Registrar"
- Preencha: Nome, E-mail e Senha
- Clique em "Criar Conta"

### 3. Criar um Jogo (Admin)

Para criar um jogo, você precisa criar uma conta primeiro. Depois:

- Acesse: `http://localhost:8000/games/create`
- Preencha:
  - Nome do Jogo
  - Valor do Prêmio
  - Máximo de Jogadores
- Clique em "Criar Jogo"

### 4. Comprar Cartela

- Entre em uma sala de jogo
- Clique em "Comprar Cartela (R$ 10,00)"
- A cartela será gerada automaticamente

### 5. Sortear Números (Admin)

- Acesse: `http://localhost:8000/admin/games`
- Clique em "Sortear Número" no jogo desejado
- Os números serão sorteados e as cartelas atualizadas automaticamente

---

## 🛠️ Solução de Problemas

### Erro: "Class not found"
```bash
composer dump-autoload
```

### Erro: "Connection refused" ou erro de conexão com banco
- Verifique se o MySQL está rodando
- Confirme as credenciais no arquivo `.env`
- Teste a conexão:
  ```bash
  mysql -u seu_usuario -p -e "SHOW DATABASES;"
  ```

### Erro: "The stream or file could not be opened"
Crie as pastas manualmente:
```bash
mkdir storage\framework\sessions
mkdir storage\framework\views
mkdir storage\framework\cache
```

### Erro: "Permission denied" (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### Erro ao executar migrações
- Certifique-se de que o banco `bingozen` existe
- Verifique se as credenciais no `.env` estão corretas
- Tente criar o banco novamente

---

## 📝 Comandos Úteis

### Limpar Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Recriar Banco (CUIDADO: Apaga todos os dados)
```bash
php artisan migrate:fresh
```

### Ver Rotas Disponíveis
```bash
php artisan route:list
```

### Abrir Tinker (Console Interativo)
```bash
php artisan tinker
```

---

## 🎯 Checklist de Instalação

Marque cada item conforme completa:

- [ ] PHP 8.1+ instalado
- [ ] Composer instalado
- [ ] MySQL instalado e rodando
- [ ] `composer install` executado
- [ ] Arquivo `.env` criado e configurado
- [ ] Banco de dados `bingozen` criado
- [ ] `php artisan key:generate` executado
- [ ] `php artisan migrate` executado
- [ ] `php artisan serve` iniciado
- [ ] Site acessível em `http://localhost:8000`

---

## 🚀 Próximos Passos Após Instalação

1. ✅ Criar uma conta de usuário
2. ✅ Adicionar créditos (pelo perfil)
3. ✅ Criar um jogo
4. ✅ Comprar cartelas
5. ✅ Sortear números e testar o sistema

---

## 💡 Dicas

- Mantenha o terminal com `php artisan serve` aberto enquanto desenvolve
- Use `Ctrl + C` para parar o servidor
- Para produção, configure um servidor web (Apache/Nginx) real
- Faça backup do banco de dados regularmente

---

**🎉 Pronto! Seu BingoZen está funcionando!**

