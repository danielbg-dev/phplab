<?php
# Dentro del código que valida la sesión en cada página protegida
$idle_timeout = 1800;      # 30 minutos
$absolute_timeout = 28800; # 8 horas

# Checa el tiempo de inactividad...
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $idle_timeout)) {
    session_destroy();
    # Redirigir al login
}

# Checa el tiempo de inactividad...
if (isset($_SESSION['created_at']) && (time() - $_SESSION['created_at'] > $absolute_timeout)) {
    session_destroy();
    # Redirigir al login
}

$_SESSION['last_activity'] = time();

