# Instalação Rápida - Clean PHP Architecture

## Pré-requisitos

- PHP 8.1 ou superior
- Composer
- MySQL ou SQLite
- Git

## Passos para Instalação

### 1. Clone o repositório
```bash
git clone https://github.com/diegorondao/clean-php-architecture.git
cd clean-php-architecture
```

### 2. Instale as dependências
```bash
composer install
```

### 3. Configure o ambiente
```bash
cp env.example .env
```

Edite o arquivo `.env` com suas configurações:
```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=clean_php_architecture
DB_USERNAME=root
DB_PASSWORD=

JWT_SECRET=your-super-secret-key-change-this-in-production
JWT_EXPIRATION=3600
```

### 4. Configure o banco de dados

**Para MySQL:**
```bash
mysql -u root -p -e "CREATE DATABASE clean_php_architecture;"
```

**Para SQLite:**
```bash
touch database/database.sqlite
```

### 5. Execute as migrações
```bash
php scripts/migrate.php
```

### 6. Inicie o servidor
```bash
php -S localhost:8000 -t public
```

### 7. Teste a API
```bash
curl http://localhost:8000/
```

## Testes

### Executar todos os testes
```bash
composer test
```

### Executar testes unitários
```bash
composer test:unit
```

### Executar testes de integração
```bash
composer test:integration
```

## Exemplos de Uso

### Registrar um usuário
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "João Silva",
    "email": "joao@example.com",
    "password": "senha123"
  }'
```

### Fazer login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "joao@example.com",
    "password": "senha123"
  }'
```

### Listar usuários (com token)
```bash
curl -X GET http://localhost:8000/api/users \
  -H "Authorization: Bearer {seu-token-aqui}"
```

## Estrutura do Projeto

```
clean-php-architecture/
├── src/
│   ├── Domain/           # Entidades, Value Objects, Interfaces
│   ├── Application/      # Casos de uso, DTOs, Serviços
│   ├── Infrastructure/   # Repositórios, Banco de dados, Auth
│   └── Interface/        # Controladores, Middleware, Rotas
├── public/               # Ponto de entrada
├── tests/                # Testes automatizados
├── scripts/              # Scripts de migração
└── composer.json         # Dependências
```

## Endpoints da API

### Autenticação
- `POST /api/auth/register` - Registrar usuário
- `POST /api/auth/login` - Fazer login
- `GET /api/auth/me` - Validar token

### Usuários (protegidos)
- `GET /api/users` - Listar usuários
- `GET /api/users/{id}` - Buscar usuário
- `POST /api/users` - Criar usuário
- `PUT /api/users/{id}` - Atualizar usuário
- `DELETE /api/users/{id}` - Remover usuário

## Tecnologias Utilizadas

- **PHP 8.1+** - Linguagem principal
- **Slim Framework** - Microframework para APIs
- **PHP-DI** - Container de injeção de dependência
- **PHPUnit** - Framework de testes
- **JWT** - Autenticação com tokens
- **MySQL/SQLite** - Banco de dados
- **Clean Architecture** - Padrão arquitetural

## Suporte

Para dúvidas ou problemas, abra uma issue no repositório ou entre em contato:

- **Autor**: Diego Rondão
- **LinkedIn**: [Diego Rondão](https://www.linkedin.com/in/diego-rondao/)
- **GitHub**: [@diegorondao](https://github.com/diegorondao) 