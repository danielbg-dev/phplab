<?php

    # Al iniciar sesión, guardar el fingerprint
    $fingerprint = hash('sha256', 
        $_SERVER['HTTP_USER_AGENT'] . '|' . 
        $_SERVER['HTTP_ACCEPT_LANGUAGE']
    );
    $_SESSION['fingerprint'] = $fingerprint;

    # En cada petición posterior, compara
    $current_fingerprint = hash('sha256', 
        $_SERVER['HTTP_USER_AGENT'] . '|' . 
        $_SERVER['HTTP_ACCEPT_LANGUAGE']
    );

    if (!hash_equals($_SESSION['fingerprint'], $current_fingerprint)) {
        // Destruir la sesión y forzar re-login
    }

