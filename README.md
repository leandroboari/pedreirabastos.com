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

Envie os arquivos para o servidor, rode `composer install --no-dev` e crie o `config.inc.php` (a partir do `config.example.inc.php`) com as credenciais de produção. Não versione `config.inc.php` nem `vendor/`.
