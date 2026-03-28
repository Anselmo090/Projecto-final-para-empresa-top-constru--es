/**
 * Validação Client-Side do Formulário de Login - formulario.js
 * Valida credenciais ANTES de enviar para processar.php
 * Credenciais hardcoded: "Admin" / "2204"
 */

// ======================================
// AGUARDAR CARREGAMENTO DO DOM
// ======================================
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector("#meuformulario");

    if (form) {
        // ======================================
        // EVENTO SUBMIT DO FORMULÁRIO
        // ======================================
        form.addEventListener('submit', (event) => {
            // 1. Captura valores dos campos
            let nome = document.querySelector("#nome").value.trim();
            let senha = document.querySelector("#senha").value.trim();
            let erroDeNome = document.querySelector("#erroNome");
            let erroDeSenha = document.querySelector("#erroSenha");

            // 2. Limpa erros anteriores
            erroDeNome.innerHTML = "";
            erroDeSenha.innerHTML = "";
            let temErro = false;

            // ======================================
            // 3. VALIDAÇÃO DE CAMPOS VAZIOS (comentada)
            // ======================================
            /*
            if (nome === "") {
                erroDeNome.innerHTML = "Por favor escreva o seu nome! 😒";
                erroDeNome.style.color = "red"
                temErro = true;
            }

            if (senha === "") {
                erroDeSenha.innerHTML = "Por favor escreva a sua senha! 😰";
                erroDeNome.style.color = "red"
                temErro = true;
            }
            */

            // ======================================
            // 4. VALIDAÇÃO DE CREDENCIAIS (PRINCIPAL)
            // Só executa se campos não vazios (temErro=false)
            // ======================================
            if (!temErro) {
                // Verifica credenciais hardcoded do sistema
                if (nome !== "Admin" || senha !== "2204") {
                    erroDeNome.innerHTML ="Dados incorretos 🤷‍♀️! atualiza e tenta novamente"
                    erroDeNome.style.color = "red"
                    temErro = true;
                }
            }

            // ======================================
            // 5. BLOQUEAR ENVIO SE ERRO
            // ======================================
            if (temErro) {
                event.preventDefault();  // Impede POST para processar.php
            }
        });
    }
});
