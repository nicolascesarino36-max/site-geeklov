<?php

$host    = 'mysql';  // este valor funcionou no seu computador
$usuario = 'root';
$senha   = 'root';       // se der "Access denied", teste '' (vazio)
$banco   = 'geeklov';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Erro de conexão: ' . $e->getMessage());
    http_response_code(500);
    die($debug
        ? 'Erro de conexão: ' . htmlspecialchars($e->getMessage())
        : 'Não foi possível conectar ao banco de dados.');
}