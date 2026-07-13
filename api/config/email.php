<?php

/**
 * Configuración de Email SMTP
 *
 * Lee credenciales desde variables de entorno (.env)
 * Dotenv ya parsea correctamente las comillas, así que puedes usar:
 * MAIL_FROM_NAME="MIH Avisos"
 *
 * IMPORTANTE: Este archivo está en .gitignore
 */

return [
  'smtp' => [
    'host' => $_ENV['SMTP_HOST'] ?? 'smtp.office365.com',
    'port' => (int)($_ENV['SMTP_PORT'] ?? 587),
    'secure' => $_ENV['SMTP_SECURE'] ?? 'tls',
    'auth' => true,
    'username' => $_ENV['SMTP_USERNAME'] ?? 'avisos@mih.cl',
    'password' => $_ENV['SMTP_PASSWORD'] ?? '',
  ],

  'from' => [
    'email' => $_ENV['MAIL_FROM_EMAIL'] ?? 'avisos@mih.cl',
    'name' => $_ENV['MAIL_FROM_NAME'] ?? 'MIH Avisos'
  ],

  'reply_to' => [
    'email' => $_ENV['MAIL_REPLY_TO'] ?? 'avisos@mih.cl',
    'name' => $_ENV['MAIL_FROM_NAME'] ?? 'MIH Avisos'
  ],

  'alertas' => [
    'email' => $_ENV['MAIL_ALERTAS'] ?? 'mpereira@mih.cl',
    'name' => 'Martin Pereira'
  ],

  'debug' => ($_ENV['MAIL_DEBUG'] ?? 'false') === 'true',
];
