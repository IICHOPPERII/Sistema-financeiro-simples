# Configuração do Banco de Dados MySQL

Para configurar o banco de dados MySQL no projeto, siga os seguintes passos:

## 1. Configurar o arquivo .env

Abra o arquivo `.env` na raiz do projeto e configure as seguintes variáveis:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_financeiro
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

Substitua:
- `sistema_financeiro` pelo nome do seu banco de dados
- `seu_usuario` pelo seu usuário do MySQL
- `sua_senha` pela sua senha do MySQL

## 2. Criar o banco de dados

Execute no MySQL:

```sql
CREATE DATABASE sistema_financeiro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## 3. Executar as migrations

Após configurar o `.env`, execute:

```bash
php artisan migrate
```

Isso criará todas as tabelas necessárias:
- `users` (já criada pelo Laravel)
- `lancamentos` (tabela de lançamentos financeiros)

## 4. Criar um usuário de teste (opcional)

Para testar o login, você pode criar um usuário através do registro na aplicação ou via tinker:

```bash
php artisan tinker
```

E então:

```php
$user = \App\Models\User::create([
    'name' => 'Teste',
    'email' => 'teste@teste.com',
    'password' => bcrypt('password'),
]);
```
