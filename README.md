# Sistema de Cadastro de Alunos (CRUD) - Laravel

Olá! Meu nome é **Alexandre**, sou programador JR entrando no mercado de trabalho.  
Este projeto foi desenvolvido como um teste pessoal para demonstrar meu nível técnico em PHP/Laravel, pois meu trabalho como professor limita meu tempo para entrevistas presenciais.

O projeto consiste em um **CRUD simples de alunos**, com login, validação de token e restrição de acesso baseado em usuário autenticado.  

> **Observação:** Este CRUD não possui a funcionalidade de editar alunos, apenas criar, listar e excluir.

---

## Tecnologias Utilizadas

- PHP 8.3
- Laravel 12
- MySQL
- Blade Templates (simples, sem layouts)

---

## Funcionalidades

1. Página de **Login**.
2. **Validação de login por token** (apenas usuários autenticados podem manipular os dados).
3. CRUD de alunos:
   - **Criar aluno**
   - **Listar alunos do usuário logado**
   - **Excluir aluno**
4. Validação de e-mail no front-end (`type="email"` e pattern).

---

## Como testar o projeto

Siga estes passos:

### 1. Clonar o repositório

```bash
git clone https://github.com/seuusuario/sistema-login-laravel.git
cd sistema-login-laravel

/*
composer install
npm install

cp .env.example .env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_login
DB_USERNAME=root
DB_PASSWORD=


php artisan key:generate

php artisan migrate
php artisan db:seed


<!-- 
Testar login

E-mail: teste@exemplo.com
Senha: 12345678

Após login, você será redirecionado para o dashboard, onde poderá criar novos alunos ou excluir os existentes.

Observações

O botão de editar foi removido propositalmente.

Apenas usuários autenticados podem visualizar e manipular os dados.

O projeto é simples, mas demonstra habilidades em:

- Laravel (Models, Controllers, Views, Migrations)
- Autenticação básica e tokens
- Relação 1:N entre usuário e alunos
- Validação de dados
-->
