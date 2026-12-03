<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $queryString = http_build_query(['finalizada' => time()]);
    header('Location:./login-form.php?' . $queryString);
    exit;
}

http_response_code(400);
exit;
?>

