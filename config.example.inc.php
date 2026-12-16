<?php
/*
 * Modelo de configuração.
 * Copie para config.inc.php e preencha os valores:
 *   cp config.example.inc.php config.inc.php
 * O config.inc.php não é versionado (contém credenciais).
 */

define("VERSION", "1.1"); // usado para cache-busting dos assets

// Google reCAPTCHA (https://www.google.com/recaptcha/admin)
define("CAPTCHA_SITE_KEY", "");
define("CAPTCHA_SECRET_KEY", "");

// E-mail / SMTP
define("MAIL_SUBJECT", "Contato Pedreira Bastos");
define("MAIL_NAME", "Pedreira Bastos");
define("MAIL_FROM", "");   // remetente e também destinatário das mensagens
define("SMTP_HOST", "");
define("SMTP_USER", "");
define("SMTP_PASS", "");
define("SMTP_PORT", 587);  // STARTTLS

// Dados exibidos no site
define("NAME", "Pedreira Bastos");
define("TITLE", "Pedreira Bastos - Construindo sonhos, pedra por pedra");
define("DESCRIPTION", "");
define("PHONE", "");          // formatado, ex.: (75) 0000-0000
define("PHONE_FULL", "");     // só dígitos, usado em links tel:
define("WHATSAPP", "");       // formatado
define("WHATSAPP_FULL", "");  // só dígitos
define("INSTAGRAM", "");      // usuário, sem @
define("EMAIL", "");
define("ADDRESS", "");
define("CNPJ", "");
