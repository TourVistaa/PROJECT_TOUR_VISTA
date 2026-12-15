<?php
// backend/auth/processar_login.php
session_start();

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../frontend/login/index.php');
    exit;
}

$acao = $_POST['acao'] ?? 'entrar';
$email = trim(strtolower($_POST['email'] ?? ''));
$senha = $_POST['senha'] ?? '';

function voltarComErro(string $modo, string $mensagem): void
{
    $paramModo = urlencode($modo);
    $paramErro = urlencode($mensagem);
    header("Location: ../../frontend/login/index.php?modo={$paramModo}&erro={$paramErro}");
    exit;
}

if ($acao === 'registar') {
    $nome = trim($_POST['nome'] ?? '');

    if (mb_strlen($nome) < 2) {
        voltarComErro('registar', 'Indique o seu nome (pelo menos 2 caracteres).');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        voltarComErro('registar', 'Introduza um endereço de e-mail válido.');
    }

    if (strlen($senha) < 6) {
        voltarComErro('registar', 'A palavra-passe deve ter pelo menos 6 caracteres.');
    }

    // Verifica se já existe um utilizador com este e-mail
    $stmt = $pdo->prepare('SELECT id FROM Utilizador WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    if ($stmt->fetch()) {
        voltarComErro('registar', 'Já existe uma conta registada com este e-mail.');
    }

    $passwordHash = password_hash($senha, PASSWORD_DEFAULT);

    // Insere novo utilizador com perfil VIAJANTE e estado ativo
    $stmtInsert = $pdo->prepare(
        'INSERT INTO Utilizador (nome, email, password_hash, tipo_utilizador, estado_conta)
         VALUES (:nome, :email, :password_hash, :tipo_utilizador, :estado_conta)'
    );
    $stmtInsert->execute([
        'nome' => $nome,
        'email' => $email,
        'password_hash' => $passwordHash,
        'tipo_utilizador' => 'VIAJANTE',
        'estado_conta' => 'ativo',
    ]);

    $novoId = (int) $pdo->lastInsertId();
    session_regenerate_id(true);
    $_SESSION['utilizador'] = [
        'id' => $novoId,
        'nome' => $nome,
        'email' => $email,
        'tipo_utilizador' => 'VIAJANTE',
    ];

    header('Location: ../../frontend/index.php');
    exit;
}

// Ação padrão: entrar
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
    voltarComErro('entrar', 'Preencha o e-mail e a palavra-passe.');
}

$stmt = $pdo->prepare(
    'SELECT id, nome, email, password_hash, tipo_utilizador, estado_conta
     FROM Utilizador
     WHERE email = :email
     LIMIT 1'
);
$stmt->execute(['email' => $email]);
$utilizador = $stmt->fetch();

if (!$utilizador || !password_verify($senha, $utilizador['password_hash'])) {
    voltarComErro('entrar', 'E-mail ou palavra-passe incorretos.');
}

if ($utilizador['estado_conta'] !== 'ativo') {
    voltarComErro('entrar', 'A sua conta não está ativa neste momento.');
}

session_regenerate_id(true);
$_SESSION['utilizador'] = [
    'id' => (int) $utilizador['id'],
    'nome' => $utilizador['nome'],
    'email' => $utilizador['email'],
    'tipo_utilizador' => $utilizador['tipo_utilizador'],
];

header('Location: ../../frontend/index.php');
exit;
