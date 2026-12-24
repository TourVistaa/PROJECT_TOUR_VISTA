<?php
// auth.php — validação de API Key (molde da aula) + sessão/perfis do TourVista

function auth_json_error(int $code, string $message): void {
    if (!headers_sent()) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode([
    'error' => $message,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function get_header_value(string $name): ?string {
    if (function_exists('getallheaders')) {
    $headers = getallheaders();
    if (is_array($headers)) {
        foreach ($headers as $k => $v) {
        if (strcasecmp($k, $name) === 0) {
            return trim((string)$v);
        }
        }
        }
    }

    $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
    if (!empty($_SERVER[$key])) {
    return trim((string)$_SERVER[$key]);
    }

    return null;
}

function require_api_key(PDO $pdo): array {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    return [];
    }

    $apiKey = get_header_value('X-API-Key');
    if (!$apiKey) {
    auth_json_error(401, 'API key em falta no header X-API-Key');
    }

    $stmt = $pdo->prepare('SELECT id, active FROM api_keys WHERE api_key = ? LIMIT 1');
    $stmt->execute([$apiKey]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row || (int)$row['active'] !== 1) {
    auth_json_error(403, 'API key inválida ou inativa');
    }

    $upd = $pdo->prepare('UPDATE api_keys SET last_used_at = NOW() WHERE id = ?');
    $upd->execute([$row['id']]);

    return $row;
}

function start_auth_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
    return;
    }

    session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    ]);

    session_start();
}

function current_user(): ?array {
    start_auth_session();

    if (empty($_SESSION['user']) || !is_array($_SESSION['user'])) {
    return null;
    }

    return $_SESSION['user'];
}

function require_login(): array {
    $user = current_user();
    if (!$user) {
    auth_json_error(401, 'Sessão não iniciada');
    }

    return $user;
}

function require_role(array $allowedRoles): array {
    $user = require_login();
    $role = strtoupper((string)($user['role'] ?? ''));

    $normalized = array_map(static fn($r) => strtoupper((string)$r), $allowedRoles);
    if (!in_array($role, $normalized, true)) {
    auth_json_error(403, 'Sem permissão para esta operação');
    }

    return $user;
}