<?php
session_set_cookie_params([
    'lifetime' => 0,          // Se borra al cerrar el navegador
    'path'     => '/',
    'domain'   => '',         // Restringir al dominio actual
    'secure'   => true,       // Solo enviar por HTTPS (obligatorio en producción)
    'httponly' => true,       // Inaccesible para JavaScript (mitiga robo vía XSS)
    'samesite' => 'Lax',   // 'Lax' o 'Strict' para limitar envío entre sitios
]);
session_start();

