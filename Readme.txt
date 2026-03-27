# Ticketing API (Laravel)

## Descrição Geral

API de gestão de tickets construída em Laravel, com autenticação via Sanctum, permissões baseadas em Roles e Testes.

___

## Base de Dados

Base de dados  composta por três entidades principais: users, tickets e comments.

### Users
Tabela que representa os utilizadores da aplicação.

Campos:
- id
- name
- email
- password
- role (user ou admin)
- timestamps

Um utilizador pode ter vários tickets e vários comentários.

___

### Tickets
Tabela que representa tickets criados pelos utilizadores.

Campos:
- id
- title
- description
- status (open, wip, closed)
- user_id
- timestamps

Um ticket pertence a um utilizador e pode ter vários comentários.

___

### Comments
Tabela que representa comentários associados a tickets.

Campos:
- id
- content
- user_id
- ticket_id
- timestamps

Cada comentário pertence a um utilizador e a um ticket.

___

## Relações entre entidades

- User → hasMany Tickets
- User → hasMany Comments
- Ticket → belongsTo User
- Ticket → hasMany Comments
- Comment → belongsTo User
- Comment → belongsTo Ticket

___

## Roles e Permissões

A aplicação tem dois tipos de utilizador: user e admin.

### User
Pode:
- Criar tickets
- Ver apenas os seus tickets
- Criar comentários nos seus tickets
- Ver comentários dos seus tickets

Não pode:
- Ver tickets de outros utilizadores
- Alterar status de tickets
- Eliminar tickets
- Eliminar comentários
- Alterar roles

---

### Admin
Pode:
- Ver todos os tickets
- Ver todos os comentários
- Criar comentários em qualquer ticket
- Atualizar status de tickets ou role de utilizadores
- Eliminar tickets
- Eliminar comentários
- Alterar roles de utilizadores

---

## API Routes

### Autenticação (público)
- POST /api/register
- POST /api/login

### Autenticado (Sanctum)
- POST /api/logout

### Tickets
- GET /api/tickets
- POST /api/tickets
- GET /api/tickets/{id}
- PATCH /api/tickets/{id} (admin)
- DELETE /api/tickets/{id} (admin)

### Comments
- GET /api/tickets/{ticket}/comments
- POST /api/tickets/{ticket}/comments
- GET /api/comments/{id}
- DELETE /api/comments/{id} (admin)

### Users (admin)
- PATCH /api/users/{id}/role

___

## Middleware e Segurança

A API usa dois middlewares principais:

- auth:sanctum → protege rotas autenticadas
- role:admin → restringe ações administrativas

As regras de acesso são reforçadas tanto em middleware como nos controllers.

___

## Controllers

### TicketController
- Filtra tickets por utilizador (exceto admin)
- Permite criação de tickets por utilizadores autenticados
- Admin pode atualizar status e eliminar tickets

___

### CommentController
- Utilizadores só podem comentar nos seus tickets
- Admin pode comentar em qualquer ticket
- Apenas admin pode eliminar comentários

___

### AuthController
- Registo de utilizadores (role default: user)
- Login com geração de tokens
- Logout com revogação de tokens
- Admin pode alterar roles de utilizadores

___

## Testes

A aplicação inclui testes de integração (Feature Tests) que validam regras de negócio e segurança.

### Auth Tests
- Registo de utilizador
- Login com token
- Falha de login com credenciais inválidas
- Proteção de rotas sem autenticação
- Logout
- Alteração de roles por admin
- Bloqueio de ações de admin para users

### Ticket Tests
- Criação de tickets
- Isolamento de dados por utilizador
- Admin vê todos os tickets
- Admin pode alterar status

### Comment Tests
- Criar comentários em tickets próprios
- Bloqueio de comentários em tickets de outros users
- Admin pode comentar em qualquer ticket
- Admin pode eliminar comentários

___

## Resumo

API de ticketing com:

- Autenticação com Sanctum
- Sistema de roles (user/admin)
- Gestão de tickets
- Sistema de comentários
- Controlo de permissões a nível de API
- Testes automatizados para regras críticas