# 🚀 EXECUTAR BINGOZEN AGORA - Guia Rápido

## ⚠️ ANTES DE COMEÇAR

### 1. Instale o Composer (se ainda não tiver)
- Windows: Baixe https://getcomposer.org/Composer-Setup.exe
- Execute e instale
- Abra um NOVO terminal após instalação

### 2. Instale o MySQL (se ainda não tiver)
- Baixe: https://dev.mysql.com/downloads/installer/
- Instale e anote usuário/senha criados

---

## 📋 SEQUÊNCIA DE COMANDOS

Abra o PowerShell ou CMD na pasta do projeto e execute:

### Passo 1: Instalar Dependências
```bash
composer install
```
⏱️ Aguarde 2-5 minutos...

### Passo 2: Criar arquivo .env
**No PowerShell:**
```powershell
Copy-Item .env.example .env
```

**No CMD:**
```cmd
copy .env.example .env
```

### Passo 3: Configurar Banco de Dados

1. Abra o arquivo `.env` com o Bloco de Notas
2. Procure por essas linhas:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bingozen
DB_USERNAME=root
DB_PASSWORD=
```
3. Altere:
   - `DB_USERNAME` = seu usuário MySQL (geralmente `root`)
   - `DB_PASSWORD` = sua senha MySQL
   - Se quiser, pode mudar `DB_DATABASE` para outro nome

### Passo 4: Criar Banco de Dados

**Opção A: Pelo MySQL Workbench ou phpMyAdmin**
- Crie um banco chamado `bingozen`
- Collation: `utf8mb4_unicode_ci`

**Opção B: Pelo Terminal**
```bash
mysql -u root -p
```
Digite sua senha, depois:
```sql
CREATE DATABASE bingozen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### Passo 5: Gerar Chave
```bash
php artisan key:generate
```

### Passo 6: Criar Tabelas
```bash
php artisan migrate
```

### Passo 7: Iniciar Servidor
```bash
php artisan serve
```

---

## 🎉 PRONTO!

Abra o navegador em: **http://localhost:8000**

---

## 📝 TESTE RÁPIDO

1. ✅ Clique em "Registrar" e crie uma conta
2. ✅ Faça login
3. ✅ No Dashboard, adicione créditos (pelo Perfil)
4. ✅ Crie um jogo em `/games/create`
5. ✅ Entre na sala e compre uma cartela
6. ✅ Como admin, sorteie números em `/admin/games`

---

## 🆘 PROBLEMAS COMUNS

### "composer não é reconhecido"
→ Instale o Composer (veja INSTALAR_COMPOSER.md)

### "Erro de conexão com banco"
→ Verifique se MySQL está rodando e se as credenciais no `.env` estão corretas

### "Class not found"
→ Execute: `composer dump-autoload`

### "The stream or file could not be opened"
→ Crie as pastas manualmente:
   - `storage/framework/sessions`
   - `storage/framework/views`
   - `storage/framework/cache`

---

**Precisa de mais ajuda? Veja GUIA_EXECUCAO.md para mais detalhes.**

