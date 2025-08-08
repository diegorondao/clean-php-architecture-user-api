# Clean PHP Architecture - User Management API

[![PHP](https://img.shields.io/badge/PHP-8.1+-blue.svg)](https://php.net/)
[![Composer](https://img.shields.io/badge/Composer-2.0+-orange.svg)](https://getcomposer.org/)
[![PHPUnit](https://img.shields.io/badge/PHPUnit-10.0+-green.svg)](https://phpunit.de/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![Architecture](https://img.shields.io/badge/Architecture-Clean%20Architecture-green.svg)](https://blog.cleancoder.com/uncle-bob/2012/08/13/the-clean-architecture.html)

> **Clean PHP Architecture - User Management API** é uma implementação de referência de uma API RESTful moderna para gerenciamento de usuários, construída com PHP 8.1+ seguindo os princípios da Clean Architecture.

## 📋 Sobre o Projeto

O **Clean PHP Architecture - User Management API** é uma implementação de referência que demonstra como construir uma API escalável, testável e mantível seguindo os princípios da Clean Architecture em PHP. O projeto serve como exemplo prático de boas práticas de desenvolvimento de software.

### 🎯 Diferenciais Técnicos

- **Clean Architecture**: Separação clara entre camadas de domínio, aplicação, infraestrutura e interface
- **Injeção de Dependência**: Container leve para gerenciamento de dependências
- **Testes Automatizados**: Cobertura completa com PHPUnit (unitários e integração)
- **Validação Robusta**: Validação de dados com regras de negócio
- **Segurança**: Hash de senhas com `password_hash()` e autenticação JWT
- **Documentação**: API documentada com exemplos de uso

### 🏗️ Arquitetura do Projeto

O projeto segue os princípios da **Clean Architecture** com separação clara de responsabilidades:

```
┌─────────────────────────────────────────────────────────────┐
│                    Interface Layer                          │
│  ┌─────────────────┐  ┌─────────────────┐  ┌──────────────┐ │
│  │   Controllers   │  │   Middleware    │  │   Routes     │ │
│  └─────────────────┘  └─────────────────┘  └──────────────┘ │
└─────────────────────────────────────────────────────────────┘
                                │
┌─────────────────────────────────────────────────────────────┐
│                   Application Layer                         │
│  ┌─────────────────┐  ┌─────────────────┐  ┌──────────────┐ │
│  │   Use Cases     │  │      DTOs       │  │  Interfaces  │ │
│  │   Services      │  │                 │  │              │ │
│  └─────────────────┘  └─────────────────┘  └──────────────┘ │
└─────────────────────────────────────────────────────────────┘
                                │
┌─────────────────────────────────────────────────────────────┐
│                      Domain Layer                           │
│  ┌─────────────────┐  ┌─────────────────┐  ┌──────────────┐ │
│  │    Entities     │  │  Value Objects  │  │  Exceptions  │ │
│  │   Interfaces    │  │                 │  │              │ │
│  └─────────────────┘  └─────────────────┘  └──────────────┘ │
└─────────────────────────────────────────────────────────────┘
                                │
┌─────────────────────────────────────────────────────────────┐
│                  Infrastructure Layer                       │
│  ┌─────────────────┐  ┌─────────────────┐  ┌──────────────┐ │
│  │   Repositories  │  │   Database      │  │   External   │ │
│  │                 │  │   Connection    │  │   Services   │ │
│  └─────────────────┘  └─────────────────┘  └──────────────┘ │
└─────────────────────────────────────────────────────────────┘
```

### 📁 Estrutura de Diretórios

```
clean-php-architecture/
├── src/
│   ├── Domain/                    # Camada de domínio
│   │   ├── Entities/             # Entidades de domínio
│   │   ├── Interfaces/           # Contratos de repositório
│   │   ├── Exceptions/           # Exceções de domínio
│   │   └── ValueObjects/         # Objetos de valor
│   ├── Application/              # Lógica de aplicação
│   │   ├── UseCases/            # Casos de uso
│   │   ├── DTOs/                # Data Transfer Objects
│   │   ├── Interfaces/          # Contratos de serviços
│   │   └── Services/            # Serviços de aplicação
│   ├── Infrastructure/           # Implementações externas
│   │   ├── Repositories/        # Repositórios concretos
│   │   ├── Database/            # Conexão com banco
│   │   ├── Auth/                # Autenticação JWT
│   │   └── Validation/          # Validação de dados
│   └── Interface/                # Camada de interface
│       ├── Controllers/         # Controladores HTTP
│       ├── Middleware/          # Middlewares
│       └── Routes/              # Definição de rotas
├── public/                       # Ponto de entrada
│   └── index.php                # Front controller
├── config/                       # Configurações
│   ├── .env.example             # Exemplo de variáveis
│   └── database.php             # Configuração do banco
├── tests/                        # Testes automatizados
│   ├── Unit/                    # Testes unitários
│   └── Integration/             # Testes de integração
├── composer.json                 # Dependências
├── .env.example                  # Exemplo de variáveis
└── README.md                     # Documentação
```

## 🛠️ Tecnologias e Bibliotecas

### Backend
- **PHP 8.1+** - Linguagem principal
- **Composer** - Gerenciador de dependências
- **Slim Framework** - Microframework para APIs
- **PHP-DI** - Container de injeção de dependência
- **vlucas/phpdotenv** - Gerenciamento de variáveis de ambiente

### Banco de Dados
- **MySQL/SQLite** - Banco de dados
- **PDO** - Abstração de banco de dados

### Testes
- **PHPUnit** - Framework de testes
- **PHPUnit Mock** - Framework de mocking

### Segurança
- **JWT** - JSON Web Tokens para autenticação
- **password_hash()** - Hash seguro de senhas

## 🚀 Instalação e Setup

### Pré-requisitos

- PHP 8.1 ou superior
- Composer
- MySQL ou SQLite
- Git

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
cp .env.example .env
```

Edite o arquivo `.env` com suas configurações:

```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=clean_php_architecture
DB_USERNAME=root
DB_PASSWORD=

JWT_SECRET=your-secret-key-here
JWT_EXPIRATION=3600
```

### 4. Configure o banco de dados

```bash
# Para MySQL
mysql -u root -p -e "CREATE DATABASE clean_php_architecture;"

# Para SQLite (cria automaticamente)
touch database/database.sqlite
```

### 5. Execute as migrações

```bash
php scripts/migrate.php
```

### 6. Inicie o servidor de desenvolvimento

```bash
php -S localhost:8000 -t public
```

A API estará disponível em: `http://localhost:8000`

## 📚 Endpoints da API

### Autenticação

#### Registrar Usuário
```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "João Silva",
  "email": "joao@example.com",
  "password": "senha123"
}
```

#### Login
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "joao@example.com",
  "password": "senha123"
}
```

### Usuários

#### Listar Usuários
```http
GET /api/users
Authorization: Bearer {token}
```

#### Criar Usuário
```http
POST /api/users
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Maria Santos",
  "email": "maria@example.com",
  "password": "senha456"
}
```

#### Buscar Usuário
```http
GET /api/users/{id}
Authorization: Bearer {token}
```

#### Atualizar Usuário
```http
PUT /api/users/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Maria Santos Atualizada",
  "email": "maria.nova@example.com"
}
```

#### Excluir Usuário
```http
DELETE /api/users/{id}
Authorization: Bearer {token}
```

## 🧪 Testes

### Executar todos os testes

```bash
composer test
```

### Executar testes específicos

```bash
# Testes unitários
composer test:unit

# Testes de integração
composer test:integration

# Testes com cobertura
composer test:coverage
```

### Executar testes individuais

```bash
# Teste específico
./vendor/bin/phpunit tests/Unit/Domain/Entities/UserTest.php

# Teste com filtro
./vendor/bin/phpunit --filter testCreateUser
```

## 📋 Exemplos de Uso

### Usando cURL

#### 1. Registrar um usuário
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "João Silva",
    "email": "joao@example.com",
    "password": "senha123"
  }'
```

#### 2. Fazer login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "joao@example.com",
    "password": "senha123"
  }'
```

#### 3. Listar usuários (com token)
```bash
curl -X GET http://localhost:8000/api/users \
  -H "Authorization: Bearer {seu-token-aqui}"
```

### Usando Postman

1. Importe a coleção `postman/clean-php-architecture.postman_collection.json`
2. Configure a variável de ambiente `base_url` como `http://localhost:8000`
3. Execute as requisições na ordem: Register → Login → Users

## 📊 Padrões e Convenções

### Padrões de Código

- **PSR-4 Autoloading**: Estrutura de namespaces seguindo PSR-4
- **PSR-12 Coding Standards**: Padrões de codificação PHP
- **Clean Architecture**: Separação clara entre camadas
- **Dependency Injection**: Injeção de dependências via container
- **Repository Pattern**: Abstração do acesso a dados
- **DTO Pattern**: Transferência de dados entre camadas

### Estrutura de Commits

```
feat: adiciona funcionalidade de criação de usuário
fix: corrige validação de email
docs: atualiza documentação da API
test: adiciona testes para validação de usuário
refactor: refatora repositório de usuários
```

### Versionamento da API

- **Semantic Versioning**: MAJOR.MINOR.PATCH
- **Backward Compatibility**: Mantida entre versões minor
- **Deprecation Policy**: Avisos antecipados para breaking changes

## 🤝 Como Contribuir

### 1. Fork o projeto

### 2. Crie uma branch para sua feature

```bash
git checkout -b feature/nova-funcionalidade
```

### 3. Desenvolva sua feature

- Siga os padrões de código estabelecidos
- Adicione testes para novas funcionalidades
- Mantenha a cobertura de testes

### 4. Execute os testes

```bash
composer test
```

### 5. Commit suas mudanças

```bash
git commit -m "feat: adiciona nova funcionalidade"
```

### 6. Push para a branch

```bash
git push origin feature/nova-funcionalidade
```

### 7. Abra um Pull Request

- Descreva as mudanças realizadas
- Inclua testes se aplicável
- Atualize a documentação se necessário

## 📄 Licença

Este projeto está licenciado sob a Licença MIT - veja o arquivo [LICENSE](LICENSE) para detalhes.

## 👥 Contato

- **Autor**: Diego Rondão
- **LinkedIn**: [Diego Rondão](https://www.linkedin.com/in/diego-rondao/)
- **GitHub**: [@diegorondao](https://github.com/diegorondao)

## 🙏 Agradecimentos

- Clean Architecture por Uncle Bob
- Comunidade PHP
- Slim Framework
- PHPUnit

---

**Clean PHP Architecture - User Management API** - Implementação de referência com arquitetura limpa em PHP 🚀 