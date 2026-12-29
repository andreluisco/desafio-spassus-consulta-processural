# Portal de Consulta Processual

## Objetivo

Desenvolver um módulo de consulta processual. O foco é a qualidade front-end, componentes reutilizáveis, integração e usabilidade; não é necessário implementar um sistema judicial real.

### Stack

- PHP 8.2+ com Symfony e Twig; 
- Bootstrap 5; 
- JavaScript; 
- Stimulus; 
- Git, Composer; Node/NPM apenas se necessário para assets; 
- Banco de dados PostgreSQL modelado de forma funcional.

## Como executar

### Pré-requisitos

- Git
- Docker com Docker Compose v2

Não é necessário instalar PHP, Composer ou PostgreSQL na máquina.

### Instalação

1. Clone o repositório e entre na pasta:

   ```bash
   git clone https://github.com/andreluisco/desafio-spassus-consulta-processural.git consulta-processual
   ```
   
   ```bash
   cd consulta-processual
   ```

2. Crie o arquivo de configuração:

   ```bash
   cp .env.example .env
   ```

3. Construa as imagens e inicie os containers:

   ```bash
   docker compose up -d --build --wait
   ```

4. Instale as dependências do PHP:

   ```bash
   docker compose exec web composer install
   ```

5. Crie as tabelas do banco:

   ```bash
   docker compose exec web bin/console doctrine:migrations:migrate --no-interaction
   ```

6. Preencha o banco com os dados fictícios:

   ```bash
   docker compose exec web bin/console doctrine:fixtures:load --no-interaction
   ```

   > Este comando apaga os dados atuais do banco antes de criar os novos.

7. Acesse http://localhost:8080 (ou na porta definida em `LOCAL_PORT`)

### Configuração

As portas e as credenciais do banco ficam no arquivo `.env`. 

> Se alguma das portas já estiver em uso, altere no bloco "Ports on the local machine (host)" do .env e execute o passo 3 novamente.

>  Para acessar o banco com um cliente SQL, use o host localhost, a porta `DB_PORTALJURIDICO_PORT` e as credenciais do bloco "Database Credentials" do .env.

### Testes

Os testes usam um banco separado, `app_test`. Crie o banco e as tabelas uma única vez:

```bash
docker compose exec web bin/console doctrine:database:create --env=test --if-not-exists
```

```bash
docker compose exec web bin/console doctrine:migrations:migrate --env=test --no-interaction
```

Execute os testes:

```bash
docker compose exec web vendor/bin/pest
```

### Comandos úteis

| Ação | Comando |
|---|---|
| Ver o estado dos containers | `docker compose ps` |
| Ver os logs | `docker compose logs -f web` |
| Abrir um terminal no container | `docker compose exec web bash` |
| Parar, mantendo os dados | `docker compose down` |
| Parar e **apagar os dados do banco** | `docker compose down -v` |

## Decisões técnicas

### Organização do código

O código é dividido em módulos: `LegalCase` tem tudo sobre processos e `Common` tem o que serve para qualquer módulo. `LegalCase` pode usar `Common`, nunca o contrário.

| Pasta | Conteúdo |
|---|---|
| `src/LegalCase/Domain` | Entidades, listas fixas (enums) e a interface do repositório |
| `src/LegalCase/Infrastructure` | Consultas ao banco e dados fictícios |
| `src/LegalCase/Presentation` | Controllers, componentes e páginas de processos |
| `src/Common/Presentation` | Componentes de uso geral: `Button`, `Badge`, `InputText`, `Select`, `IndicatorCard`, `Drawer`... |
| `assets/modules/legal-case` | JavaScript e CSS de processos |
| `assets/shared` e `assets/core` | CSS dos componentes de uso geral, cores e tipografia |

### Banco de dados

As tabelas seguem o modelo de dados do desafio, com estas mudanças:

- **`situacao` e `polo` são enums do PHP, não tabelas.** São listas fixas e o código depende dos valores, por exemplo para a cor do badge. O banco também valida os valores, com `CHECK`.
- **`data_ultima_mov` é atualizada por um trigger.** A data acompanha sempre a tabela `movimentacao`, mesmo quando a alteração é feita direto no banco.
- **`cpf_cnpj` é único**, para não repetir a mesma pessoa ou empresa.
- **`advogado` é um booleano**, no lugar de `S` ou `N`.
- **`descricao` de `processo` não foi criada**, porque nenhuma tela usa esse campo.

A busca por parte ignora acentos e maiúsculas: "flavia" encontra "Flávia". Para isso é usada a extensão `unaccent` do PostgreSQL.

### Dados fictícios

São 12 processos, 4 em cada situação, criados com a biblioteca Faker. Nenhum dado é real. Os nomes e números gerados são sempre os mesmos.

### Busca sem recarregar a página

O JavaScript pede a mesma URL da página e troca só os indicadores e os resultados. O HTML vem sempre do Twig, que escapa o conteúdo, e não é preciso manter uma API separada. Os filtros ficam na URL: o botão "Voltar" funciona e o link de uma busca pode ser compartilhado.

### Favoritos

Os favoritos ficam em um cookie do navegador, com os números dos processos. O projeto não tem login, então uma tabela no banco não teria um usuário para relacionar. Com o cookie, o Symfony monta a página de favoritos com o mesmo componente de lista da consulta.

A limitação é que os favoritos existem só naquele navegador. Em um sistema com login, eles ficariam no banco.

### Front-end sem Node

Os arquivos CSS e JavaScript são servidos pelo AssetMapper do Symfony. Não há etapa de build e não é necessário instalar Node ou NPM.

## Cenário

Uma equipe jurídica precisa localizar processos, acompanhar a situação e visualizar movimentações. Desenvolva uma página de pesquisa, uma lista de resultados e uma área de detalhes. Use pelo menos 12 registros fictícios e 3 situações distintas; não utilize dados pessoais reais. 

## Funcionalidades

- Pesquisa por número ou parte, com botão Buscar e Limpar filtros 
- Filtro por situação (todas, em andamento, aguardando ato, baixado)
- Resultados com número, parte, classe, situação, última movimentação e ação Detalhes 
- Detalhes em modal ou painel lateral, com no mínimo 3 movimentações cronológicas 
- Indicadores de resumo (total e por situação), calculados a partir dos dados 
- Exibir carregamento, resultado vazio e erro de requisição 
- Layout responsivo: tabela no desktop; cards ou solução acessível equivalente no celular 
- Pelo menos quatro componentes Twig reutilizáveis: badge, campo de filtro, card de indicador e item de resultado 
- Interações JavaScript sem recarregar a página inteira; controle de eventos e atualização do DOM

### Critérios de aceite

- Os filtros funcionam isolados e combinados, incluindo ausência de resultados; 
- A interface mantém funcionamento em 375px, 768px e 1280px sem rolagem horizontal da página; 
- Há feedback visual durante busca e falhas; a navegação por teclado funciona em botões e modal; 
- Conteúdo dinâmico é escapado de forma segura; não há HTML inseguro inserido diretamente; 
- Componentes aceitam parâmetros, não dependem de dados fixos e são usados em mais de um contexto; 
- Projeto inicia seguindo instruções do README em ambiente limpo. 

### Opcionais

- Stimulus com controllers pequenos e coesos; 
- Testes automatizados; 
- Acessibilidade adicional e paginação; 
- Melhorias fundamentadas de UX ou estrutura de componentes; 
- Implementação para a funcionalidade de Favoritos. 
