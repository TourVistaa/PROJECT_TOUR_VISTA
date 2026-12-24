<?php
// db.php — ficheiro responsável por criar a ligação à base de dados via PDO.

// Configurações da base de dados
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('DB_PORT') ?: '3306';
$dbName = getenv('DB_NAME') ?: 'tourvista';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';

// Opções de PDO para melhor segurança e desempenho
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,     // lança exceções em caso de erro
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // retorna resultados como arrays associativos
  PDO::ATTR_EMULATE_PREPARES => false,              // usa prepared statements reais
  PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4" // garante encoding UTF-8 completo
];

// Tenta criar a ligação (PDO = PHP Data Object)
try {
    $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    error_log('[TourVista DB] ' . $e->getMessage());

    if (!headers_sent()) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    }

    echo json_encode([
    'error' => 'Erro de ligação à base de dados',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
