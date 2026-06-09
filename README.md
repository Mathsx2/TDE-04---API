# 🎬 API REST de Filmes

API REST desenvolvida em PHP com o framework Slim 4, seguindo o padrão MVC com DAO e PDO para acesso ao banco de dados MySQL.

## 🗂️ Estrutura de Pastas

```
api-filmes/
├── config/
│   └── Conexao.php          # Conexão com o banco (Singleton PDO)
├── controller/
│   └── FilmeController.php  # Lógica de cada endpoint
├── dao/
│   └── FilmeDAO.php         # Acesso ao banco de dados
├── model/
│   └── Filme.php            # Classe modelo
├── routes/
│   └── filmes.php           # Definição das rotas
├── vendor/                  # Dependências (gerado pelo Composer)
├── composer.json
└── index.php                # Ponto de entrada da aplicação
```

## ⚙️ Tecnologias

- PHP 8+
- Slim Framework 4
- PDO + MySQL

## 🚀 Como rodar

### 1. Instalar dependências
```bash
composer install
```

### 2. Configurar o banco de dados

Crie o banco e a tabela executando o SQL abaixo:

```sql
CREATE DATABASE filmes_db;
USE filmes_db;

CREATE TABLE filmes (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL
);
```

### 3. Configurar a conexão

Edite o arquivo `config/Conexao.php` com seus dados:

```php
new \PDO('mysql:host=localhost;dbname=filmes_db', 'seu_usuario', 'sua_senha');
```

### 4. Iniciar o servidor

```bash
php -S localhost:8080
```

## 📡 Endpoints

| Método   | Rota          | Descrição              |
|----------|---------------|------------------------|
| `GET`    | /filmes       | Lista todos os filmes  |
| `GET`    | /filmes/{id}  | Busca filme por ID     |
| `POST`   | /filmes       | Cadastra novo filme    |
| `PUT`    | /filmes/{id}  | Atualiza filme por ID  |
| `DELETE` | /filmes/{id}  | Remove filme por ID    |

## 🧪 Exemplos de uso

### Listar todos
```http
GET http://localhost:8080/filmes
```

### Buscar por ID
```http
GET http://localhost:8080/filmes/1
```

### Cadastrar
```http
POST http://localhost:8080/filmes
Content-Type: application/json

{
  "nome": "Matrix"
}
```

### Atualizar
```http
PUT http://localhost:8080/filmes/1
Content-Type: application/json

{
  "nome": "Matrix Reloaded"
}
```

### Deletar
```http
DELETE http://localhost:8080/filmes/1
```

## 📄 Respostas da API

### Sucesso — `200 OK`
```json
{
  "id": 1,
  "nome": "Matrix"
}
```

### Criado — `201 Created`
```json
{
  "id": 2,
  "nome": "Interestelar"
}
```

### Não encontrado — `404 Not Found`
```json
{
  "erro": "Filme não encontrado"
}
```

### Dado inválido — `400 Bad Request`
```json
{
  "erro": "O campo nome é obrigatório"
}
```
## 📝 Observação

A pasta `vendor/` não é versionada neste repositório pois é gerada
automaticamente pelo Composer. Após clonar o projeto, execute
`composer install` para instalar todas as dependências necessárias.