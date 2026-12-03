<?php

$correos = [
    'juanb@noexiste.mail.com.mx',
    'ana(123)@ noexiste.mail.com.mx',    
    'pedro@@mail.com.mx',
    'victoria@mail.com.mx',
    '@mail.com.mx',
    'felix_jk@mail.com.mx\n',
    'paola @ mail.com.mx',
    'arturo@prueba.com.mx,',
];

$procesados = [];
foreach($correos as $correo) {
    $revisado = [
        'original' => $correo,
        'limpio' => null,
        'valido' => null,
    ];    

    $limpio = filter_var($correo, FILTER_SANITIZE_EMAIL);    
    $revisado['limpio'] = $limpio;    

    $validado = filter_var($correo, FILTER_VALIDATE_EMAIL);    
    $revisado['valido'] = $validado;

    $procesados[] = $revisado;
}
?>

<h1>Limpiar correos</h1>
<table border="1" cellpadding="10" cellspacing="0">
    <thead>
    <tr>
        <th>Original</th>
        <th>Limpio</th>
        <th>Validado</th>
        <th>Estatus</th>
    </tr>
    <thead>
    <?php foreach($procesados as $r): ?>
    <tr>
        <td><?php echo $r['original']; ?></td>
        <td><?php echo $r['limpio']; ?></td>
        <td><?php echo $r['valido']; ?></td>
        <td>&nbsp;</td>
    </tr>
    <?php endforeach; ?>
</table>
