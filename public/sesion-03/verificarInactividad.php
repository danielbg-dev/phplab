<?php
function verificarSesionActiva($rutaLogin = 'login.php')
{
    // 1) Iniciar sesión si no está iniciada
    if (session_status() === PHP_SESSION_NONE) {
        // Configurar cookie ANTES de session_start()
        session_set_cookie_params([
            'lifetime' => 0,                    // cookie de sesión del navegador
            'path'     => ini_get('session.cookie_path') ?: '/',
            'domain'   => ini_get('session.cookie_domain') ?: '',
            'secure'   => (bool) ini_get('session.cookie_secure'),
            'httponly' => (bool) ini_get('session.cookie_httponly'),
            'samesite' => ini_get('session.cookie_samesite') ?: 'Lax',
        ]);
        session_start();
    }

    // 2) Tiempo de inactividad permitido (en segundos)
    //    Usamos un valor propio porque gc_maxlifetime no es el TTL de la cookie.
    $tiempo_inactividad = 10; // 30 minutos — ajústalo a tu gusto

    // 3) Verificar inactividad
    if (isset($_SESSION['ultima_actividad'])) {
        $inactivo = time() - $_SESSION['ultima_actividad'];

        if ($inactivo > $tiempo_inactividad) {
            // Destruir sesión
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    [
                        'expires'  => time() - 42000,
                        'path'     => $params['path'],
                        'domain'   => $params['domain'],
                        'secure'   => $params['secure'],
                        'httponly' => $params['httponly'],
                        'samesite' => $params['samesite'] ?? 'Lax',
                    ]
                );
            }
            session_destroy();

            // Redirigir (comillas dobles o concatenación)
            header('Location: ' . $rutaLogin . '?expirada=1');
            exit;
        }
    }

    // 4) Renovar marca de tiempo (sliding expiration)
    $_SESSION['ultima_actividad'] = time();
}