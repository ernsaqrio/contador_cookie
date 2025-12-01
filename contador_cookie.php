<?php
$cookieName = 'visitas_usuario';

if (isset($_COOKIE[$cookieName])) {
    $visitas = (int)$_COOKIE[$cookieName] + 1;
} else {
    $visitas = 1;
}
setcookie($cookieName, $visitas, time() + (365 * 24 * 60 * 60)
, '/');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contador con cookies</title>
</head>
<body>
    <h1>Has visitado esta página <?= $visitas ?> veces</h1>
</body>
</html>
