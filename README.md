# Achados e Perdidos - UTFPR

Sistema web full-stack para registrar e gerenciar itens **perdidos** e **encontrados** no campus.

## Projeto

- **Autenticação**: cadastro e login
- **Perfis**:
  - **Usuário**: cria/edita/exclui apenas os próprios itens; comenta; pode reivindicar itens encontrados
  - **Admin**: pode alterar status de qualquer item e aprovar/recusar reivindicações
- **Itens (CRUD)**: título, descrição, foto, categoria, local aproximado e (opcional) coordenadas
- **Comentários**: adicionar comentário no detalhe do item
- **Reivindicação**: em itens **Encontrado** + **Em verificação**, usuário envia prova (texto + imagem opcional) e o admin aprova/recusa
- **Histórico de status**: log de alterações de status por item
- **API JSON (somente leitura)**:
  - `GET /api/items?status=&category=&page=`
  - `GET /api/items/{id}`

## Requisitos

- PHP 8.4+
- Composer 2+
- Node.js 20+
- SQLite 3

## Instalação e configuração

```bash
git clone <URL_DO_REPO>
cd frameworks-desenvolvimento

cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

php artisan storage:link

npm install
npm run build

php artisan serve
```

Abra `http://127.0.0.1:8000`.

### Variáveis do .env

- **Banco**: já vem configurado para SQLite no `.env.example` (`DB_CONNECTION=sqlite`)
- **Timezone/idioma**: `APP_LOCALE=pt_BR` e `APP_DISPLAY_TIMEZONE=America/Sao_Paulo`
- **Uploads**: em desenvolvimento use `FILESYSTEM_DISK=local` (padrão)

## Dados de teste

O seed cria:

- **2 usuários** (admin e usuário)
- **8 itens**
- comentários e reivindicações de exemplo
- histórico de status

### Logins

- **Admin**: `admin@utfpr.br` / `SenhaTeste123!`
- **Usuário**: `usuario@utfpr.br` / `SenhaTeste123!`

## Roteiro rápido de teste

1. Faça login como **Usuário** e crie um registro **Perdido** e um **Encontrado**.
2. Abra um item e adicione comentários.
3. Em um item **Encontrado** com status **Em verificação**, clique em **Reivindicar** e envie uma prova.
4. Faça login como **Admin** e:
   - atualize o **Status do item**
   - aprove/recuse a reivindicação
   - verifique o **Histórico de status** no detalhe do item

## API JSON

### Listar itens

`GET /api/items?status=&category=&page=`

Exemplos:

```bash
curl "http://127.0.0.1:8000/api/items"
curl "http://127.0.0.1:8000/api/items?status=em_verificacao"
curl "http://127.0.0.1:8000/api/items?category=Documentos"
```

### Detalhes do item

`GET /api/items/{id}`

```bash
curl "http://127.0.0.1:8000/api/items/1"
```

## Storage de arquivos

- **Dev (local)**: uploads ficam em `storage/app/public` e são servidos via `public/storage` (requer `php artisan storage:link`).
