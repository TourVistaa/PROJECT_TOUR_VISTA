<?php
// frontend/login/index.php
$modo = $_GET['modo'] ?? 'entrar';
$modo = in_array($modo, ['entrar', 'registar'], true) ? $modo : 'entrar';
$erro = isset($_GET['erro']) ? trim((string) $_GET['erro']) : '';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TOURVISTA — Acesso à Conta</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="topo">
    <a href="../index.php" class="marca">TOURVISTA</a>
    <a href="../index.php" class="voltar">← Voltar à página inicial</a>
  </header>

  <main class="container-login">
    <section class="cartao-login">
      <div class="abas">
        <button type="button" id="tab-entrar" class="aba <?= $modo === 'entrar' ? 'ativa' : '' ?>">
          Entrar
        </button>
        <button type="button" id="tab-registar" class="aba <?= $modo === 'registar' ? 'ativa' : '' ?>">
          Criar conta
        </button>
      </div>

      <!-- Formulário de Entrar -->
      <form
        id="form-entrar"
        class="formulario <?= $modo === 'entrar' ? 'visivel' : '' ?>"
        method="post"
        action="../../backend/auth/processar_login.php"
        novalidate
      >
        <input type="hidden" name="acao" value="entrar" />

        <h1>Bem-vindo de volta</h1>
        <p class="subtitulo">Aceda às suas viagens e planos na TOURVISTA.</p>

        <div class="campo">
          <label for="login-email">E-mail</label>
          <input type="email" id="login-email" name="email" placeholder="exemplo@email.com" required />
        </div>

        <div class="campo">
          <label for="login-senha">Palavra-passe</label>
          <div class="campo-senha">
            <input type="password" id="login-senha" name="senha" placeholder="A sua palavra-passe" required />
            <button type="button" class="btn-mostrar" data-alvo="login-senha">Mostrar</button>
          </div>
        </div>

        <p class="mensagem-feedback" id="feedback-entrar" role="alert">
          <?= $modo === 'entrar' && $erro !== '' ? htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') : '' ?>
        </p>

        <button type="submit" class="btn-primario">Entrar</button>
      </form>

      <!-- Formulário de Registo / Criar Conta -->
      <form
        id="form-registar"
        class="formulario <?= $modo === 'registar' ? 'visivel' : '' ?>"
        method="post"
        action="../../backend/auth/processar_login.php"
        novalidate
      >
        <input type="hidden" name="acao" value="registar" />

        <h1>Crie a sua conta</h1>
        <p class="subtitulo">Comece a planejar novas viagens com a TOURVISTA.</p>

        <div class="campo">
          <label for="registo-nome">Nome completo</label>
          <input type="text" id="registo-nome" name="nome" placeholder="O seu nome" required />
        </div>

        <div class="campo">
          <label for="registo-email">E-mail</label>
          <input type="email" id="registo-email" name="email" placeholder="exemplo@email.com" required />
        </div>

        <div class="campo">
          <label for="registo-senha">Palavra-passe</label>
          <div class="campo-senha">
            <input type="password" id="registo-senha" name="senha" placeholder="Mínimo de 6 caracteres" required />
            <button type="button" class="btn-mostrar" data-alvo="registo-senha">Mostrar</button>
          </div>
        </div>

        <p class="mensagem-feedback" id="feedback-registar" role="alert">
          <?= $modo === 'registar' && $erro !== '' ? htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') : '' ?>
        </p>

        <button type="submit" class="btn-primario">Criar conta</button>
      </form>
    </section>
  </main>

  <script src="login.js"></script>
</body>
</html>
