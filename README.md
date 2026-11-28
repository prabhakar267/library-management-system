# Library Management System

Sistema de gerenciamento de biblioteca: painel para o bibliotecário cadastrar livros, aprovar estudantes e controlar empréstimos e devoluções, além de páginas públicas de busca de livros e cadastro de estudantes.

Este repositório é um fork de [prabhakar267/library-management-system](https://github.com/prabhakar267/library-management-system), usado no trabalho **"Evolução e Modernização de um Sistema Legado"** (UCSAL). O sistema foi atualizado de Laravel 4.2 para Laravel 13 e agora está sendo refatorado.

| | Legado (tag `legacy-laravel-4.2`) | Atual |
|---|---|---|
| PHP | 5.6 | 8.5 |
| Laravel | 4.2.22 | 13 |
| MySQL | 5.7 | 8.4 |
| Ambiente | instalação manual (XAMPP, mcrypt) | Docker (Laravel Sail) |
| Testes | nenhum | testes de caracterização + CI |

O front-end ainda é o original: Bootstrap 2, jQuery 1.9 e templates Underscore.js.

## Pré-requisitos

- **Docker** com o motor rodando (`docker info` deve responder).
- **Git**.
- No **Windows**: WSL2, com o repositório clonado **dentro do WSL** (`~/...`), e não em `/mnt/c/...`. Em `/mnt/c`, o Sail fica muito lento e as permissões dos scripts quebram.

PHP e Composer locais **não** são necessários: tudo roda em contêineres.

## Primeira execução

1. Clonar e entrar na pasta:

   ```bash
   git clone git@github.com:gjoao11/library-management-system.git
   cd library-management-system
   ```

2. Instalar as dependências com um contêiner temporário. O `vendor/bin/sail` só passa a existir depois disso:

   ```bash
   docker run --rm \
       -u "$(id -u):$(id -g)" \
       -v "$(pwd):/var/www/html" \
       -w /var/www/html \
       laravelsail/php84-composer:latest \
       composer install --ignore-platform-reqs
   ```

   Se você tem PHP 8.3+ e Composer instalados, basta `composer install`.

3. Criar o `.env` e subir os contêineres. Na primeira vez, o Docker constrói a imagem, o que demora alguns minutos:

   ```bash
   cp .env.example .env
   ./vendor/bin/sail up -d
   ```

4. Gerar a chave da aplicação e criar o banco com os dados de demonstração:

   ```bash
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan migrate:fresh --seed
   ```

5. Abrir http://localhost:8080 e entrar com `bibliotecario` / `DemoBiblioteca123`.

As credenciais e todos os dados de demonstração são fictícios e servem só para uso local. Eles são os mesmos do ambiente do legado (`legacy/seed/data.php`), para que as duas versões mostrem telas idênticas.

### Portas

| Serviço | Endereço |
|---|---|
| Aplicação | http://localhost:8080 (`APP_PORT`) |
| MySQL | `localhost:3308` (`FORWARD_DB_PORT`), usuário `sail`, senha `password` |

Se alguma porta estiver em uso, troque o valor no `.env`.

## Dia a dia

Crie um atalho para não digitar `./vendor/bin/sail` toda vez:

```bash
alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'   # bash/zsh
abbr -a sail vendor/bin/sail                                          # fish
```

| Comando | Para quê |
|---|---|
| `sail up -d` / `sail stop` | Subir / parar os contêineres |
| `sail artisan ...` | Comandos do Artisan |
| `sail composer ...` | Composer dentro do contêiner |
| `sail artisan migrate:fresh --seed` | Recriar o banco com os dados de demonstração (**apaga tudo**) |
| `sail test` | Rodar os testes |
| `sail pint` | Formatar o código |
| `sail mysql` | Abrir o cliente do MySQL |

## Testes e estilo

```bash
sail test           # testes de feature, no banco MySQL "testing"
sail pint --test    # confere a formatação sem alterar nada
sail pint           # formata
```

- Os testes são **de caracterização**: registram o comportamento atual do sistema, inclusive o estranho, para que a refatoração não mude nada sem querer. Se um teste quebrar porque o comportamento mudou **de propósito**, atualize o teste no mesmo PR e explique a mudança na descrição.
- Eles rodam no banco `testing`, separado do `laravel`, então rodar os testes não apaga os dados usados no navegador.
- O CI (GitHub Actions) roda o Pint e os testes em todo PR, com PHP 8.5 e MySQL 8.4. Os dois checks são obrigatórios para o merge.

## Como contribuir

1. Crie uma branch a partir do `master` atualizado:

   ```bash
   git switch master && git pull
   git switch -c tipo/descricao-curta     # ex.: refactor/livros-service
   ```

2. Faça commits pequenos, no formato [Conventional Commits](https://www.conventionalcommits.org/pt-br/) (`feat:`, `fix:`, `refactor:`, `test:`, `docs:` etc.).

3. Antes do push, rode `sail pint` e `sail test`.

4. Abra o PR **para este repositório**. Como ele é um fork, o GitHub sugere o repositório original (`prabhakar267/library-management-system`) como base: troque o seletor de base para `gjoao11/library-management-system`, branch `master`.

5. O `master` é protegido:
   - o merge só acontece via PR, com **1 aprovação** de outra pessoa do grupo e o CI verde;
   - o merge é feito com **"Create a merge commit"**, porque squash e rebase estão desabilitados para preservar o histórico.

### `git blame`

O commit que formatou o código todo com o Pint está listado em `.git-blame-ignore-revs`. O GitHub já o ignora. No seu clone, rode uma vez:

```bash
git config blame.ignoreRevsFile .git-blame-ignore-revs
```

## Versão legada

O sistema original (Laravel 4.2, PHP 5.6, MySQL 5.7) roda em Docker a partir da tag `legacy-laravel-4.2`, para comparação e demonstração lado a lado. Veja [`legacy/README.md`](legacy/README.md).

Ele roda em http://127.0.0.1:8081 e pode ficar no ar junto com a versão atual.

## Funcionalidades

- **Acesso público:** busca de livros e formulário de cadastro de estudante.
- **Bibliotecário** (com login):
  - busca de livros, exemplares e estudantes no painel inicial;
  - cadastro de livros: informa-se a quantidade de exemplares e cada exemplar recebe um ID automaticamente;
  - aprovação ou rejeição dos estudantes cadastrados e listagem dos aprovados;
  - empréstimo e devolução de exemplares, e listagem dos empréstimos em andamento.
- **Categorias de estudante** com limite de empréstimos simultâneos.

Capturas de tela da versão original (2015) estão em [`meta/`](meta/README.md).

## Licença e créditos

Sistema original de [Prabhakar Gupta](https://github.com/prabhakar267), sob a [licença MIT](LICENSE). O front-end usa o template [Edmin](http://egrappler.com/responsive-bootstrap-admin-template-edmin/), baseado em Bootstrap 2.2.2.
