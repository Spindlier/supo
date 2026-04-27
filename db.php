<?php
// O Railway preenche estas variáveis automaticamente para você
$host = getenv('MYSQLHOST');
$port = getenv('MYSQLPORT');
$db   = getenv('MYSQLDATABASE');
$user = getenv('MYSQLUSER');
$pass = getenv('MYSQLPASSWORD');

try {
    // Conexão interna segura entre o servidor PHP e o MySQL
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Se houver erro, ele será exibido na tela para te ajudar a debugar
    die("Erro na conexão: " . $e->getMessage());
}
?>