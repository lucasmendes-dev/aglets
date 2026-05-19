# 📦 Desafio Técnico – Laravel Products API

Este repositório contém a implementação do **Desafio Técnico Laravel** para o desenvolvimento de uma API RESTful de alta performance destinada ao gerenciamento de produtos.

---

## 🚀 Funcionalidades Principais

*   **CRUD Completo de Produtos:** Cadastro, consulta individual, listagem paginada, atualização parcial/completa e exclusão.
*   **Filtros Avançados & Combináveis:** Mecanismo desacoplado para filtragem dinâmica na listagem por:
    *   Busca parcial por nome (`name`) com cláusula `LIKE`.
    *   Intervalo de preço (`min_price` e `max_price`).
    *   Intervalo de estoque (`min_quantity` e `max_quantity`).
*   **Estratégia de Cache de Alta Performance:** Cacheamento automático de consultas com persistência em Redis, invalidado automaticamente por meio de eventos do Eloquent (ORM) sempre que ocorre alteração de dados.
*   **Desafio Opcional Concluído (Paginação + Cache):** Hashing dinâmico md5 baseado em parâmetros da URL (`request()->all()`) para isolar páginas e filtros no cache, prevenindo sobreposição de dados.
*   **Validação Desacoplada (Form Requests):** Validação isolada de controllers com mensagens customizadas de erro amigáveis traduzidas para o português.
*   **Padronização de Respostas HTTP:** Formatação uniforme de retornos da API contendo mensagens descritivas de sucesso, paginação padronizada e coerência de tipos primitivos (decimais de preço convertidos para float e estoque para int) utilizando API Resources.
*   **Testes Automatizados de Ponta a Ponta:** Suite de testes robustos (incluindo testes de concorrência e integridade do cache) utilizando PHPUnit.

---

## 🛠️ Tecnologias & Arquitetura
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Docker](https://img.shields.io/badge/Docker-Enabled-2496ED?style=for-the-badge&logo=docker)](https://www.docker.com)
[![Redis](https://img.shields.io/badge/Redis-Cache-DC382D?style=for-the-badge&logo=redis)](https://redis.io)
*   **Framework:** Laravel 13.x (PHP 8.5-fpm)
*   **Banco de Dados:** MySQL 8.0
*   **Camada de Cache:** Redis
*   **Ambiente de Desenvolvimento:** Docker & Docker Compose (com Nginx Alpine)
*   **Suite de Testes:** PHPUnit com RefreshDatabase

---

## 💻 Como Executar o Projeto (Passo a Passo)

A aplicação está totalmente dockerizada para simplificar a inicialização do ambiente. Certifique-se de possuir o **Docker** e o **Docker Compose** instalados na sua máquina.

### Passo 1: Clonar o Repositório
```bash
git clone https://github.com/lucasmendes-dev/aglets.git
cd aglets
```

### Passo 2: Configurar as Variáveis de Ambiente
Copie o arquivo de exemplo de ambiente e altere as variáveis caso necessário (a configuração padrão já está otimizada para o Docker):
```bash
cp .env.example .env
```

### Passo 3: Inicializar os Containers Docker
Suba a infraestrutura do projeto (PHP-FPM, Nginx, MySQL, Redis) em segundo plano:
```bash
docker compose up -d
```

### Passo 4: Instalar as Dependências do Composer
Acesse o terminal do container da aplicação e instale os pacotes PHP necessários:
```bash
docker compose exec app composer install
```

### Passo 5: Gerar a Chave da Aplicação Laravel
```bash
docker compose exec app php artisan key:generate
```

### Passo 6: Rodar as Migrations e Alimentar o Banco (Seeder)
Execute as migrations para estruturar o banco de dados.

(Opcional) Criei um ProductSeeder para criar automaticamente **100 produtos fictícios** na base para teste de paginação e filtros:
```bash
docker compose exec app php artisan migrate --seed
```

A API estará disponível e pronta para receber requisições em: **[http://localhost:8989](http://localhost:8989)**

---

## 🧪 Como Executar a Suite de Testes

Os testes cobrem todos os cenários possíveis da API: fluxos de sucesso de CRUD, filtros isolados e combinados, comportamentos de validação inválida, erros 404 de recursos não encontrados e integridade de cache com limpeza reativa.

Para rodar a suite de testes automatizados dentro do container da aplicação, utilize:

```bash
docker compose exec app php artisan test
```

Também foi criada uma pipeline de CI/CD para rodar os testes automaticamente quando o código for enviado para o repositório. O arquivo esta no diretorio .github/workflows/ci.yml

---

## 📡 Endpoints da API & Coleção do Insomnia

A API está exposta sob o prefixo `/api/v1`. Os endpoints disponíveis para produtos são:

| Método | Endpoint | Descrição | Filtros Suportados |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/products` | Lista produtos (Paginado & Cacheado) | `page`, `name`, `min_price`, `max_price`, `min_quantity`, `max_quantity` |
| `GET` | `/api/v1/products/{id}` | Busca os detalhes de um produto | Nenhum |
| `POST` | `/api/v1/products` | Cadastra um novo produto | Nenhum (Validação via Payload JSON) |
| `PUT` | `/api/v1/products/{id}` | Atualiza dados de um produto | Nenhum (Validação via Payload JSON) |
| `DELETE` | `/api/v1/products/{id}` | Remove um produto do estoque | Nenhum |

### Importando no Insomnia:
Para testar os endpoints imediatamente sem a necessidade de digitação, foi disponibilizada uma collection exportada na raiz do projeto com o nome de **`insomnia_collection.yml`**. 

1. Abra o **Insomnia**.
2. Clique em **Import** -> **From File**.
3. Selecione o arquivo [insomnia_collection.json](file:///insomnia_collection.json) localizado no diretório raiz do projeto.
4. Selecione o ambiente **Ambiente Local** no canto superior esquerdo para usar a URL padrão automaticamente.

---

## 📝 Respostas Teóricas do Desafio

As respostas teóricas exigidas pelos quesitos da avaliação estão totalmente consolidadas em português no arquivo **`respostas.md`** localizado na raiz deste projeto. Você pode visualizá-lo diretamente pelo link: [respostas.md](file:///respostas.md).
