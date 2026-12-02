<?php
$hash = "\$2y\$12\$MFiLlWDMbCKnB9ZsbRCftOKSvfcYXoJJBuI0nWNHyfFCarcu0M4tG";

$resultado = password_needs_rehash($hash, PASSWORD_DEFAULT);

var_dump($resultado);
# Devuelve: false
