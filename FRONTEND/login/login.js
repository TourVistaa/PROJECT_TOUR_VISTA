document.addEventListener("DOMContentLoaded", () => {
  const tabEntrar = document.getElementById("tab-entrar");
  const tabRegistar = document.getElementById("tab-registar");
  const formEntrar = document.getElementById("form-entrar");
  const formRegistar = document.getElementById("form-registar");
  const feedbackEntrar = document.getElementById("feedback-entrar");
  const feedbackRegistar = document.getElementById("feedback-registar");

  function trocarModo(modo) {
    const ehEntrar = modo === "entrar";

    tabEntrar.classList.toggle("ativa", ehEntrar);
    tabRegistar.classList.toggle("ativa", !ehEntrar);

    formEntrar.classList.toggle("visivel", ehEntrar);
    formRegistar.classList.toggle("visivel", !ehEntrar);

    feedbackEntrar.textContent = "";
    feedbackRegistar.textContent = "";
  }

  tabEntrar.addEventListener("click", () => trocarModo("entrar"));
  tabRegistar.addEventListener("click", () => trocarModo("registar"));

  // Mostrar / ocultar palavra-passe
  document.querySelectorAll(".btn-mostrar").forEach((botao) => {
    botao.addEventListener("click", () => {
      const idCampo = botao.dataset.alvo;
      const inputSenha = document.getElementById(idCampo);
      if (!inputSenha) return;

      const estaOculta = inputSenha.type === "password";
      inputSenha.type = estaOculta ? "text" : "password";
      botao.textContent = estaOculta ? "Ocultar" : "Mostrar";
    });
  });

  // Validação básica no envio de "Entrar"
  formEntrar.addEventListener("submit", (evento) => {
    evento.preventDefault();
    const email = document.getElementById("login-email").value.trim();
    const senha = document.getElementById("login-senha").value;

    if (!email || !email.includes("@")) {
      feedbackEntrar.textContent = "Introduza um endereço de e-mail válido.";
      return;
    }

    if (!senha) {
      feedbackEntrar.textContent = "Introduza a sua palavra-passe.";
      return;
    }

    feedbackEntrar.textContent = "Campos validados! Próximo passo: ligar ao backend PHP.";
  });

  // Validação básica no envio de "Criar conta"
  formRegistar.addEventListener("submit", (evento) => {
    evento.preventDefault();
    const nome = document.getElementById("registo-nome").value.trim();
    const email = document.getElementById("registo-email").value.trim();
    const senha = document.getElementById("registo-senha").value;

    if (nome.length < 2) {
      feedbackRegistar.textContent = "Indique o seu nome.";
      return;
    }

    if (!email || !email.includes("@")) {
      feedbackRegistar.textContent = "Introduza um endereço de e-mail válido.";
      return;
    }

    if (senha.length < 6) {
      feedbackRegistar.textContent = "A palavra-passe deve ter pelo menos 6 caracteres.";
      return;
    }

    feedbackRegistar.textContent = "Dados validados! Próximo passo: ligar ao backend PHP.";
  });
});
