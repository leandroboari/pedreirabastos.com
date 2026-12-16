# pedreirabastos.com

Site institucional da **Pedreira Bastos** (Feira de Santana - BA): uma landing page em PHP com apresentação da empresa, catálogo de produtos e formulário de contato que envia e-mail via SMTP, protegido por Google reCAPTCHA.

## Estrutura

```
.
├── index.php          # Página única (seções: home, about, products, customer-service)
├── contact.php        # Endpoint POST do formulário de contato (retorna JSON)
├── config.example.inc.php  # Modelo de configuração (versionado)
├── config.inc.php     # Configurações e credenciais — NÃO versionado
├── composer.json      # Dependências PHP (PHPMailer)
├── composer.lock
├── assets/
│   ├── css/style.css
│   ├── js/main.js     # Menu mobile
│   ├── img/           # Logos, ícones e imagens do layout
│   └── products/      # Fotos dos produtos (brita, gravilhão, pó de pedra etc.)
└── vendor/            # Gerado pelo Composer — NÃO versionado
```

## Requisitos

- PHP 7.4+ (testado com PHP 8.3)
- [Composer](https://getcomposer.org/)
- Uma conta SMTP para envio dos e-mails (hoje: Brevo)
- Chaves do Google reCAPTCHA (site key e secret key)

## Instalação

1. Instale as dependências:

   ```bash
   composer install
   ```

2. Crie o `config.inc.php` a partir do modelo e preencha as credenciais (reCAPTCHA, SMTP) e os dados de contato:

   ```bash
   cp config.example.inc.php config.inc.php
   ```

   O `config.inc.php` está no `.gitignore` porque contém credenciais; o `config.example.inc.php` é versionado e lista todas as constantes usadas pelo site.

3. Rode localmente:

   ```bash
   php -S localhost:8000
   ```

   e acesse <http://localhost:8000>.

## Formulário de contato

O formulário em `index.php` envia um `POST` para `contact.php` com `name`, `phone`, `message` e `g-recaptcha-response`. O endpoint:

1. valida os campos (mínimo de 4 caracteres cada);
2. confere o token do reCAPTCHA com a API do Google;
3. envia um e-mail HTML para `MAIL_FROM` usando PHPMailer via SMTP (STARTTLS);
4. responde em JSON: `{"success": "..."}` ou `{"errors": [{"input": "...", "message": "..."}]}`.

## Deploy

O deploy é feito por SSH com o script `deploy.sh`, que usa `rsync`.

1. Configure o acesso ao servidor (uma vez):

   ```bash
   cp .deploy.env.example .deploy.env
   ```

   Preencha `DEPLOY_HOST`, `DEPLOY_PATH`, `DEPLOY_PORT` e `REMOTE_COMPOSER` (`yes` se o servidor tem Composer; `no` para enviar o `vendor/` local). O `.deploy.env` não é versionado.

2. Crie o `config.inc.php` no servidor (uma vez), a partir do `config.example.inc.php`, com as credenciais de produção. O script nunca envia nem apaga esse arquivo.

3. Faça o deploy:

   ```bash
   ./deploy.sh --dry-run   # simula e mostra o que seria enviado
   ./deploy.sh             # envia de fato
   ```

O script envia a árvore de trabalho atual (avisa se houver alterações não commitadas), remove do servidor arquivos que não existem mais localmente e, se `REMOTE_COMPOSER=yes`, roda `composer install --no-dev` no servidor. Não são enviados: `.git/`, `.deploy.env`, `config.inc.php`, `deploy.sh` e `README.md`.

> Recomenda-se usar autenticação por chave SSH (`ssh-copy-id usuario@servidor`) para não digitar a senha a cada deploy.
