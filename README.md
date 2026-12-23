# Portfólio — João Pedro Rodrigues

Laravel 13 + Vue 3 + Tailwind CSS 4.

## Rodando localmente

Requisitos: PHP 8.3+ (com `pdo_sqlite`), Composer e Node.js.

```bash
composer setup   # instala dependências, cria o .env, migra e gera o build
composer dev     # servidor, worker da fila, logs e Vite
```

Acesse http://localhost:8000.

## Editando o conteúdo

Textos, habilidades e projetos ficam em `config/portfolio.php`.

## Idiomas

Português em `/` e inglês em `/en`. Os textos em inglês ficam em `config/portfolio_en.php`,
`lang/en.json` e `resources/views/legal/en`. Ao mudar um projeto, atualize os dois arquivos de conteúdo.

## Formulário de contato

A mensagem é validada, salva na tabela `contact_messages` e o e-mail entra na fila.
Há limite de 5 envios por minuto e um campo honeypot contra robôs.

Por padrão `MAIL_MAILER=log`: o e-mail só é escrito em `storage/logs/laravel.log`.
Para receber de verdade, configure um SMTP no `.env` (`MAIL_MAILER=smtp`, `MAIL_HOST`,
`MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`).
Em produção, mantenha um `php artisan queue:work` rodando e use `APP_DEBUG=false`.

## Testes

```bash
php artisan test
```

## Páginas legais e SEO

Revise os textos em `resources/views/legal`. O sitemap, o robots.txt e o llms.txt são gerados pelas rotas.

## Publicando na Vercel

A Vercel usa o `Dockerfile.vercel` (Container Runtime, em beta) para rodar o Laravel com FrankenPHP.
O disco não é persistente e não há worker: o e-mail é enviado na hora e a mensagem não é salva no banco.

1. Envie o projeto para um repositório no GitHub e importe-o em https://vercel.com/new.
2. Em *Environment Variables*, defina:
   - `APP_KEY`: gere com `php artisan key:generate --show`
   - `MAIL_PASSWORD`: a senha de app do Gmail
   - `APP_URL`: o endereço do site
3. Faça o deploy e envie uma mensagem de teste pelo formulário.
