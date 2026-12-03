<?php
$hash = "\$2y\$12\$MFiLlWDMbCKnB9ZsbRCftOKSvfcYXoJJBuI0nWNHyfFCarcu0M4tG";

$resultado = password_verify('Password123.', $hash);

echo "Resultado de la verificación: ";
var_dump($resultado);
# Devolvería: true

