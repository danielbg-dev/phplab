<?php
# ... Logica del login ...
if (login_correcto($usuario, $password)) {
    # Elimina la sesión antigua y crea una nueva
    # al pasar el valor de true
    session_regenerate_id(true);
    $_SESSION['id_usuario'] = $id_usuario;
}

