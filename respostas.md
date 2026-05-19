# Respostas do Desafio Técnico – Laravel

Este documento contém as respostas às perguntas teóricas exigidas pelo processo de avaliação técnica, bem como uma análise comparativa e detalhada sobre as escolhas arquiteturais do projeto.

---

## 4. Perguntas Teóricas

### 4.1 API Resources no Laravel

#### Qual é o objetivo de utilizar API Resources?
* R: Um API Resource tem como um de seus principais objetivos padronizar a saída de dados final da requsição, garantindo um melhor controle e consistência dos dados compartilhados com o 'client' que faz a request.

#### Em quais situações eles são úteis no desenvolvimento de APIs?
* R: Desacoplamento do código; Casting de Tipos Primitivos; Padronização; Estruturação de Dados (metadados).

---

### 4.2 Organização de Validação em Laravel

#### Por que utilizar Form Requests (classes específicas de validação) em vez de validar no Controller?
* R: Validar tudo no controller além de deixar o código sujo e bagunçado fere fotemente o princípio de responsabilidade única (SRP) do S.O.L.I.D. criando 'classes Deus' que resolvem tudo em um único lugar. De acordo com boas práticas de código cada classe deve ter suas próprias responsabilidades e não implementar infinitas funcionalidades que fazem um pouco de tudo.

---

### 4.3 Testes Automatizados no Laravel

#### 1. Para que servem testes automatizados em uma aplicação Laravel?
* **Prevenção de Regressões:** Garante que novas alterações ou refatorações de código não quebrem funcionalidades antigas que já estavam homologadas e funcionando.
* **Segurança na Refatoração:** Dá liberdade para o desenvolvedor reescrever partes do código com a garantia matemática de que os endpoints continuam se comportando exatamente da mesma forma.
* **Documentação Viva da Aplicação:** Os testes servem como um manual técnico atualizado de como os recursos funcionam. Um desenvolvedor novo consegue entender o comportamento esperado do sistema apenas lendo as asserções dos testes.
* **Automação de CI/CD:** Permite a integração com pipelines de Integração Contínua (GitHub Actions, GitLab CI). Se um teste falhar, o código é impedido de ir para produção de forma automatizada.
* **Economia de Tempo:** Reduz drasticamente o tempo gasto com testes manuais repetitivos utilizando ferramentas como Insomnia/Postman para testar cada fluxo após alterações no código.

#### 2. Como implementar e executar o teste de um endpoint no Laravel?
Se precisarmos criar um teste de ponta a ponta (Feature Test) para testar um endpoint da nossa API, o fluxo correto de desenvolvimento no ecossistema Laravel envolve:

* **Onde o teste seria criado:** 
  O teste seria criado dentro do diretório `tests/Feature/`. Seguindo as convenções de organização e versionamento da nossa API, o arquivo ficaria localizado em:
  `tests/Feature/Api/V1/ProductControllerTest.php`
  Ele pode ser gerado instantaneamente executando o comando Artisan:
  ```bash
  php artisan make:test Api/V1/ProductControllerTest
  ```

* **Como o endpoint seria testado:**
  A implementação dentro da classe de teste utilizaria a infraestrutura de testes HTTP do Laravel e o PHPUnit, estruturada da seguinte forma:
  1. Utilizar o trait `RefreshDatabase` para garantir que o banco de dados de testes seja limpo e as migrations sejam executadas a cada rodada de teste.
  2. Usar a Model Factory (`Product::factory()`) para preparar os dados de teste no banco em memória ou banco de testes isolado.
  3. Fazer a requisição HTTP simulada usando helpers fluídos como `$this->getJson()`, `$this->postJson()`, `$this->putJson()`, ou `$this->deleteJson()`.
  4. Validar o resultado com asserções declarativas:
     - `assertStatus(Response::HTTP_OK)` para validar o código de resposta HTTP apropriado.
     - `assertJsonStructure([...])` para validar se o contrato da API possui os campos estruturais obrigatórios.
     - `assertJson([...])` para validar o conteúdo de chaves específicas.
     - `assertDatabaseHas('products', [...])` para garantir que a inserção ou atualização de fato ocorreu no banco de dados.

* **Como executar os testes no projeto:**
  Existem duas formas principais de disparar a execução de testes no Laravel:
  
  **Opção A: Através do comando nativo do Artisan:**
  ```bash
  php artisan test
  ```
  
  **Opção B: Diretamente via executável do PHPUnit:**
  ```bash
  ./vendor/bin/phpunit
  ```
