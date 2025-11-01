# Guia de Instalação - BingoZen

Este guia detalha passo a passo como configurar o ambiente de desenvolvimento do BingoZen.

## Requisitos do Sistema

### Software Necessário
1. **PHP 8.1 ou superior**
   - Extensões necessárias:
     - PDO
     - OpenSSL
     - Mbstring
     - Tokenizer
     - XML
     - Ctype
     - JSON

2. **Composer**
   - Gerenciador de dependências PHP
   - Download: https://getcomposer.org/

3. **MySQL ou MariaDB**
   - Versão 5.7+ ou MariaDB 10.3+

4. **Servidor Web** (Opcional para desenvolvimento)
   - Apache ou Nginx
   - Ou usar o servidor built-in do PHP

## Instalação Passo a Passo

### 1. Clonar/Obter o Projeto

Se você já tem o projeto na pasta `bingozen`, pule esta etapa.

### 2. Instalar Dependências

Abra o terminal na pasta do projeto e execute:

```bash
composer install
```

Isso instalará todas as dependências do Laravel e pacotes necessários.

### 3. Configurar Arquivo de Ambiente

```bash
cp .env.example .env
```

Edite o arquivo `.env` e configure:

```env
APP_NAME=BingoZen
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bingozen
DB_USERNAME=seu_usuario_mysql
DB_PASSWORD=sua_senha_mysql
```

### 4. Gerar Chave da Aplicação

```bash
php artisan key:generate
```

### 5. Criar Banco de Dados

No MySQL, crie o banco de dados:

```sql
CREATE DATABASE bingozen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Executar Migrações

```bash
php artisan migrate
```

Isso criará todas as tabelas necessárias no banco de dados:
- users
- games
- bingo_cards
- transactions
- prizes

### 7. Criar Link Simbólico (Opcional)

Para permitir upload de arquivos (avatars):

```bash
php artisan storage:link
```

### 8. Iniciar Servidor de Desenvolvimento

```bash
php artisan serve
```

O servidor estará disponível em: `http://localhost:8000`

## Testando a Instalação

1. Acesse `http://localhost:8000`
2. Você deve ver a página inicial do BingoZen
3. Clique em "Registrar" para criar uma conta
4. Faça login e explore o dashboard

## Estrutura do Banco de Dados

Após as migrações, você terá:

- **users**: Usuários do sistema com saldo virtual
- **games**: Partidas de bingo criadas
- **bingo_cards**: Cartelas compradas pelos jogadores
- **transactions**: Histórico de depósitos e saques
- **prizes**: Prêmios ganhos pelos jogadores

## Configuração de Produção

Para ambiente de produção:

1. Altere `APP_ENV=production` e `APP_DEBUG=false` no `.env`
2. Configure o servidor web (Apache/Nginx)
3. Execute `php artisan config:cache`
4. Execute `php artisan route:cache`
5. Execute `php artisan view:cache`

## Solução de Problemas

### Erro: "Class not found"
Execute: `composer dump-autoload`

### Erro de conexão com banco de dados
Verifique as credenciais no arquivo `.env`

### Erro de permissões
No Linux/Mac, execute:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Erro ao executar migrations
Certifique-se de que o banco de dados existe e as credenciais estão corretas.

## Próximos Passos

Após a instalação, você pode:
1. Criar um usuário administrador manualmente no banco
2. Começar a desenvolver as funcionalidades avançadas
3. Configurar integrações de pagamento
4. Implementar WebSockets para atualizações em tempo real

