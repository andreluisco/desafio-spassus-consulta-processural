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

5. Acesse http://localhost:8080 (ou na porta definida em `LOCAL_PORT`)

### Configuração

As portas e as credenciais do banco ficam no arquivo `.env`. 

> Se alguma das portas já estiver em uso, altere no bloco "Ports on the local machine (host)" do .env e execute o passo 3 novamente.

>  Para acessar o banco com um cliente SQL, use o host localhost, a porta `DB_PORTALJURIDICO_PORT` e as credenciais do bloco "Database Credentials" do .env.

### Comandos úteis

| Ação | Comando |
|---|---|
| Ver o estado dos containers | `docker compose ps` |
| Ver os logs | `docker compose logs -f web` |
| Abrir um terminal no container | `docker compose exec web bash` |
| Parar, mantendo os dados | `docker compose down` |
| Parar e **apagar os dados do banco** | `docker compose down -v` |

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
