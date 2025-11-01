# BingoZen 🎲

Jogo de Bingo Online desenvolvido com Laravel e arquitetura MVC.

## 🎨 Paleta de Cores

- **Dourado**: `#FFD700` - Elementos principais, prêmios
- **Cinza**: `#808080` - Textos secundários, bordas
- **Branco**: `#FFFFFF` - Fundo, elementos claros
- **Azul Bebê**: `#89CFF0` - Destaques, botões, elementos UI

## 🛠️ Tecnologias

- PHP 8.1+
- Laravel 10.x
- Arquitetura MVC
- MySQL/MariaDB

## 📦 Instalação

### Requisitos
- PHP 8.1 ou superior
- Composer
- MySQL ou MariaDB
- Extensões PHP: PDO, OpenSSL, Mbstring, Tokenizer, XML, Ctype, JSON

### Passos

1. **Instalar dependências:**
```bash
composer install
```

2. **Configurar ambiente:**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configurar banco de dados no arquivo `.env`:**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bingozen
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

4. **Executar migrações:**
```bash
php artisan migrate
```

5. **Criar link simbólico para storage (se necessário):**
```bash
php artisan storage:link
```

6. **Iniciar servidor:**
```bash
php artisan serve
```

Acesse: `http://localhost:8000`

## 📋 Estrutura do Projeto

### Models
- **User** - Usuários do sistema (com saldo virtual)
- **Game** - Partidas de bingo
- **BingoCard** - Cartelas de bingo dos jogadores
- **Transaction** - Transações financeiras (depósitos, saques, compras)
- **Prize** - Prêmios ganhos pelos jogadores
- **Message** - Mensagens do chat

### Controllers
- **AuthController** - Autenticação (login, registro, logout)
- **GameController** - Gerenciamento de jogos e compra de cartelas
- **UserController** - Perfil e histórico do usuário
- **PaymentController** - Depósitos e saques
- **AdminController** - Painel administrativo
- **RankingController** - Sistema de ranking de jogadores
- **ChatController** - Chat por sala de jogo

### Services
- **BingoService** - Lógica de verificação de ganhadores e atualização de cartelas

### Views
- Layout principal com tema BingoZen
- Páginas de autenticação (login/registro)
- Sala de jogo com cartelas interativas
- Perfil do usuário
- Painel administrativo

## 🎮 Funcionalidades Implementadas

### Semana 1 - Planejamento e Configuração ✅
- [x] Estrutura base do Laravel
- [x] Configuração MVC
- [x] Paleta de cores BingoZen
- [x] Migrações do banco de dados

### Semana 2 - Sistema de Autenticação ✅
- [x] Registro e login de usuários
- [x] Perfil de usuário
- [x] Sistema de saldo virtual
- [x] Middleware de autenticação

### Semana 3 - Lógica do Jogo ✅
- [x] Modelos: User, Game, BingoCard, Transaction, Prize
- [x] Algoritmo de geração de cartelas
- [x] Sistema de sorteio de números
- [x] Verificação automática de ganhadores (linhas e bingo completo)
- [x] Marcação automática de números nas cartelas
- [x] Sistema de prêmios automático

### Semana 4 - Interface do Jogo ✅
- [x] Design aprimorado das cartelas de bingo
- [x] Interface do sorteio com atualizações automáticas
- [x] Painel de controle do jogo
- [x] Responsividade para mobile
- [x] Notificações de vitória

### Semana 5 - Funcionalidades Avançadas (Parcial) ✅
- [x] Sistema de salas/jogos múltiplos
- [x] Chat integrado por sala
- [x] Histórico de partidas
- [x] Ranking de jogadores (por prêmios, ganhos e participação)
- [x] Badges de ganhadores

## 🚀 Próximos Passos

- Semana 6: Integração com gateway de pagamento real
- Semana 7: Testes e otimização
- Semana 8: Deploy e lançamento

## 📁 Estrutura de Diretórios

```
bingozen/
├── app/
│   ├── Http/Controllers/     # Controllers MVC
│   └── Models/               # Models Eloquent
├── database/
│   └── migrations/           # Migrações do banco
├── public/
│   └── css/
│       └── bingozen.css      # Estilos do tema
├── resources/
│   └── views/                 # Views Blade
│       ├── layouts/          # Layouts base
│       ├── auth/            # Autenticação
│       ├── games/           # Jogos
│       ├── users/           # Usuários
│       ├── payments/        # Pagamentos
│       └── admin/           # Admin
└── routes/
    └── web.php              # Rotas web
```

## 🔒 Segurança

- Autenticação com hash de senhas
- Proteção CSRF em todos os formulários
- Validação de entrada em todos os controllers
- Middleware de autenticação

## 📝 Notas

Este projeto está em desenvolvimento conforme o cronograma de 8 semanas. A estrutura base está completa e pronta para o desenvolvimento das funcionalidades avançadas.

