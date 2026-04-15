Projeto: Clone de Twitter em Laravel
Arthur Gonçalves de Figueiredo

A ideia foi criar uma aplicação simples inspirada no Twitter, com sistema de autenticação e publicação de posts em um feed.

Funcionalidades

Cadastro e login de usuários
Criação de posts
Exibição de posts no feed
Identificação do autor de cada post
Logout do sistema

Tecnologias utilizadas

PHP
Laravel
Blade
MySQL
HTML e CSS

O que eu aprendi

Durante o desenvolvimento desse projeto, eu aprendi na prática como funciona a estrutura de um projeto em Laravel. No começo tive dificuldade com a instalação e configuração, mas depois consegui entender melhor a organização de pastas como controllers, models e views.
Também aprendi a trabalhar com rotas, principalmente protegendo rotas com autenticação, e como funciona o fluxo de login e registro de usuários usando o Breeze.
Outro ponto importante foi o uso de migrations para criar tabelas no banco de dados e relacionamentos entre models, como a relação entre usuário e posts.
Além disso, entendi melhor como funciona o envio de dados de formulários e como salvar essas informações no banco, além de exibir esses dados dinamicamente no frontend usando Blade.

Como rodar o projeto

1.Clone o repositório: git clone (link do seu repositório)

2.Entre na pasta do projeto: cd projetoTwitter

3.Instale as dependências:
composer install
npm install

4.Configure o arquivo .env (banco de dados)

5.Rode as migrations:
php artisan migrate

6.Inicie o servidor:
php artisan serve

7.Rode o frontend:
npm run dev

Acesse no navegador:
http://127.0.0.1:8000