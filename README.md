# 🎵 Top 5 músicas – Backend (Laravel API)

![Laravel](https://img.shields.io/badge/Laravel-API-FF2D20?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8+-777BB4?logo=php)
![Docker](https://img.shields.io/badge/Docker-Enabled-2496ED?logo=docker)
![Status](https://img.shields.io/badge/Status-Active-success)

API REST desenvolvida em Laravel responsável pelo gerenciamento das músicas da aplicação **Top 5 Tião Carreiro & Pardinho**.

Este projeto faz parte da versão 2.0 do sistema, que foi evoluído de uma aplicação monolítica em PHP para uma arquitetura desacoplada baseada em frontend (React) e backend (Laravel).

A API é responsável por toda a lógica de negócio da aplicação, incluindo autenticação de usuários, gerenciamento de músicas e moderação de sugestões enviadas pelos usuários.

## 📌 Funcionalidades

- Listagem das músicas (Top 5 + demais com paginação)
- Cadastro de sugestões de músicas via link do YouTube
- Sistema de autenticação de usuários
- Controle de acesso por perfil (usuário e administrador)
- Aprovação e reprovação de sugestões
- CRUD completo de músicas (admin)

## 🛠️ Stack utilizada

- PHP 8+
- Laravel
- SQLite (ou outro banco configurado)
- Composer
- Docker (opcional)

## 🔧 Pré-requisitos

Antes de executar o projeto, é necessário ter instalado:

- PHP (versão 8 ou superior)
- Composer
- SQLite ou outro banco de dados configurado
- Docker (opcional)

## ⚙️ Configuração

Clone o repositório:

```
git clone https://github.com/biavitoria/top5-backend.git
```

Acesse a pasta do projeto:

```
cd top5-backend
```

Instale as dependências:

```
composer install
```

Copie o arquivo de ambiente:

cp .env.example .env

Configure o arquivo `.env` conforme necessário (principalmente conexão com banco de dados).

Gere a chave da aplicação:

```
php artisan key:generate
```

## 🗄️ Banco de dados

Execute as migrations para criar as tabelas:

```
php artisan migrate
```

Caso existam seeders configurados:

```
php artisan db:seed
```

## 🚀 Execução

Inicie o servidor local:

```
php artisan serve
```

A API estará disponível em:

```
http://localhost:8000
```

## 🐳 Execução com Docker

Caso prefira utilizar Docker:

```
docker-compose up --build
```

Esse comando irá construir e subir os containers da aplicação e seus serviços.

## 🔗 Integração com o frontend

Este backend foi desenvolvido para ser consumido pelo frontend disponível em:

https://github.com/biavitoria/top5-frontend

Certifique-se de que a URL da API esteja corretamente configurada no frontend.

## 📌 Observações

- Rotas protegidas exigem autenticação
- Apenas administradores podem aprovar sugestões ou gerenciar músicas
- Links enviados devem ser válidos do YouTube
- A aplicação segue padrão REST para comunicação com o frontend

## 🔗 Referência

Projeto original (versão 1.0):  
https://github.com/jansenfelipe/top5-tiao-carreiro
