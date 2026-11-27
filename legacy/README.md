# Legado (Laravel 4.2) em Docker

Ambiente para rodar a versão **congelada** do sistema legado de biblioteca (Laravel 4.2.22, PHP 5.6, MySQL 5.7). Ele é usado na demonstração lado a lado e como referência de comportamento para a versão atualizada.

- O código vem da tag `legacy-laravel-4.2` deste repositório, que aponta para o commit `64e436a`. Esse é o último commit antes de o Dependabot tirar o projeto do Laravel 4.2.
- O código **não** fica duplicado no Git: o `setup.sh` extrai a tag com `git archive` para `legacy/app/` (pasta ignorada).
- Todos os dados são fictícios e o sistema só escuta em `127.0.0.1`. Não exponha este ambiente na rede.

## Pré-requisitos

- Docker com o motor rodando (`docker info` deve responder).
- Git e bash. No Windows, use o **WSL2** com o repositório clonado dentro do WSL (`~/...`), não em `/mnt/c/...`.
- A tag `legacy-laravel-4.2` no clone local. Se o `setup.sh` reclamar que ela não existe, rode `git fetch --tags`.

## Como subir

Dentro de `legacy/`:

1. Extrair o código do legado a partir da tag:

   ```bash
   ./setup.sh
   ```

2. Criar o `.env` a partir do modelo:

   ```bash
   cp .env.example .env
   ```

3. Preencher o `.env`:

   - `APP_KEY`: chave de **exatamente 32 caracteres** (letras e números):

     ```bash
     LC_ALL=C tr -dc 'A-Za-z0-9' </dev/urandom | head -c 32; echo
     ```

   - `MYSQL_ROOT_PASSWORD` e `MYSQL_PASSWORD`: senhas só com letras e números (aspas, `$` e `\` quebram a configuração gerada).

4. Subir os contêineres:

   ```bash
   docker compose up -d --build
   docker compose logs -f app
   ```

   Na primeira vez, o app instala as dependências (`composer install`), roda as migrations e insere os dados de demonstração. Espere a linha `resuming normal operations` do Apache.

5. Abrir http://127.0.0.1:8081/sign-in e entrar com o usuário de teste (abaixo).

## O que o ambiente faz sozinho

A cada subida, o `entrypoint.sh`:

1. troca a chave `'key'` de `app/config/app.php` pela `APP_KEY` do `.env`, então a chave versionada no repositório original nunca é usada;
2. gera `app/config/mysql.config.php` a partir do `.env` (host `db`);
3. roda `composer install`, só se `vendor/` ainda não existir. Isso precisa vir depois do passo 2, porque os scripts pós-instalação do Composer executam o `artisan`, que já lê o `mysql.config.php`;
4. roda `php artisan migrate`;
5. roda `seed/seed.php`, que insere os dados de demonstração.

O `.env` e a pasta `app/` ficam fora do Git.

## Dados de demonstração

O seed é **idempotente**: cada grupo de dados só é inserido se ainda não existir, então reiniciar os contêineres não duplica nada nem apaga o que foi feito pela interface.

| Dados | Conteúdo |
|---|---|
| Usuário bibliotecário | `bibliotecario` / `DemoBiblioteca123` |
| Cursos (`branches`) | ADS, CC, EC, SI |
| Categorias de livro | Literatura Brasileira, Computação, Matemática, Engenharia de Software |
| Categorias de estudante | Graduação (até 3 empréstimos), Pós-graduação (5), Docente (10) |
| Livros | 7 títulos, 16 exemplares |
| Estudantes | 3 aprovados, 2 aguardando aprovação, 1 rejeitado |
| Empréstimos em andamento | 2 (Ana Souza e Bruno Lima) |

Cursos e categorias são obrigatórios: o legado **não tem tela** para cadastrá-los. Sem eles, os selects ficam vazios e o empréstimo falha.

Os dados ficam em `seed/data.php`. A versão atualizada deve usar **os mesmos dados** no seu seeder, para as duas telas ficarem idênticas na demonstração. Se alterar um lado, altere o outro.

As credenciais são fictícias, só para a demonstração local. Não as reutilize em outro lugar.

## Telas

Endereço base: http://127.0.0.1:8081

| Nº | Tela | URL | Acesso pelo filtro de rota |
|---|---|---|---|
| 01 | Login | http://127.0.0.1:8081/sign-in | Sem sessão |
| 02 | Criação de conta | http://127.0.0.1:8081/create | Sem sessão |
| 03 | Cadastro de estudante | http://127.0.0.1:8081/student-registration | Sem sessão |
| 04 | Busca de livros | http://127.0.0.1:8081/book | Sem sessão |
| 05 | Painel inicial | http://127.0.0.1:8081/ | Autenticado |
| 06 | Cadastro de livros | http://127.0.0.1:8081/add-books | Autenticado |
| 07 | Listagem de livros | http://127.0.0.1:8081/all-books | Autenticado |
| 08 | Estudantes cadastrados | http://127.0.0.1:8081/registered-students | Autenticado |
| 09 | Aprovação de estudantes | http://127.0.0.1:8081/students-for-approval | Autenticado |
| 10 | Empréstimo e devolução | http://127.0.0.1:8081/issue-return | Autenticado |
| 11 | Empréstimos em andamento | http://127.0.0.1:8081/currently-issued | Autenticado |

As quatro primeiras páginas usam o filtro `guest`: para testá-las, saia da conta ou abra uma janela anônima.

## Comportamentos do legado já observados

Verificados neste ambiente, com os dados de demonstração. A versão atualizada vai reproduzir ou corrigir cada um, de forma deliberada:

- **Data de devolução sempre `15-Jan`** em "Empréstimos em andamento" (`GET /issue-log`). O `LogController@index` soma 14 dias a uma data que já foi convertida em texto (`"24-Nov" + 1209600`).
- **AJAX sem proteção CSRF:** cadastro de livro, aprovação de estudante e empréstimo aceitam `POST` sem token.
- **Devolução por `GET`** (`/issue-log/{id}/edit`): uma ação que altera dados é feita por uma requisição de leitura.
- **Erros expõem detalhes internos:** com `debug => true`, a resposta JSON inclui tipo da exceção, caminho do arquivo e linha.
- **Bibliotecário criado sem nome:** o formulário de criação de conta não pede `name`. Isso só funciona porque o Laravel 4.2 desliga o modo estrito do MySQL na conexão.

## Portas

| Serviço | Endereço |
|---|---|
| Aplicação (Apache + PHP) | http://127.0.0.1:8081 |
| MySQL | 127.0.0.1:3307 |

## Derrubar e recomeçar

Parar os contêineres, mantendo o banco:

```bash
docker compose down
```

Parar e apagar o banco. Na próxima subida, migrations e seed rodam do zero:

```bash
docker compose down -v
```

Extrair o código de novo (por exemplo, para descartar alterações em `app/`). O contêiner roda como root, então `vendor/` e outros arquivos gerados pertencem ao root e um `rm -rf` comum falha. Apague através do Docker:

```bash
docker compose down -v
docker run --rm -v "$PWD":/w alpine rm -rf /w/app
./setup.sh
```

Para trocar a chave, edite o `APP_KEY` no `.env` e rode `docker compose up -d`.

## Problemas comuns

- `failed to connect to the docker API`: o Docker não está rodando.
- `APP_KEY precisa ter 32 caracteres`: ajuste o `.env`.
- `not a valid object name: legacy-laravel-4.2` no `setup.sh`: falta a tag no clone local; rode `git fetch --tags`.
- `exec format error` ou `\r: not found` no `entrypoint.sh`: o arquivo está com finais de linha CRLF (comum ao editar no Windows). Rode `sed -i 's/\r$//' entrypoint.sh` e `docker compose up -d --build`.
- `Permission denied` ao rodar `./setup.sh`: `chmod +x setup.sh`.
- Porta em uso: troque a porta do serviço `app` ou `db` em `compose.yaml` e atualize este README.
