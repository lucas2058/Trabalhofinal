<?php
$user = 'if0_40622169';            
$pass = '95PpOO4gXbmNJwn';               
$host = 'sql308.infinityfree.com';       
$db   = 'if0_40622169_rede';            
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
    exit('Erro ao conectar ao banco: ' . $e->getMessage());
}
?>
