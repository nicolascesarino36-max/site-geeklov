<?php
// teste_conexao.php - abra em http://localhost/geeklov/teste_conexao.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/conexao.php';

echo '<h2>✅ Conectou ao MySQL</h2>';

try {
    $info = $pdo->query('SELECT DATABASE() AS banco, @@port AS porta, @@version AS versao')->fetch();
    echo '<p>Banco: <b>' . htmlspecialchars((string)$info['banco']) . '</b><br>';
    echo 'Porta do servidor: <b>' . $info['porta'] . '</b><br>';
    echo 'Versão: <b>' . htmlspecialchars($info['versao']) . '</b></p>';

    $total = $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
    echo '<p>✅ Tabela <b>usuarios</b> existe. Cadastros gravados: <b>' . $total . '</b></p>';
} catch (PDOException $e) {
    echo '<p>❌ Conectou, mas a tabela não existe ou deu erro: '
       . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p>Importe o banco.sql no phpMyAdmin.</p>';
}