<?php
/**
 * Processador de Login - processar.php
 * Recebe POST do formulario.php e autentica usuário
 * Credenciais hardcoded: Admin / 2204 (produção: usar hash/banco)
 */

// ======================================
// INÍCIO DA SESSÃO
// ======================================
session_start();

// ======================================
// RECEBER DADOS DO FORMULÁRIO (POST)
// ======================================
$nome = $_POST['nome'] ?? '';           // Nome do usuário
$senha_usuario = $_POST['senha_usuario'] ?? '';  // Senha (texto plano)

// ======================================
// VERIFICAÇÃO DE LOGIN (hardcoded)
// ======================================
if ($nome === "Admin" && $senha_usuario === "2204") {

    // ======================================
    // AUTENTICAÇÃO BEM-SUCEDIDA: Criar sessão
    // ======================================
    $_SESSION['usuario'] = $nome;  // Armazena nome no session para verificações futuras

    // Redireciona para dashboard principal
    header("Location: principal.php");
    exit();

} else {
    // ======================================
    // LOGIN FALHOU: Volta com parâmetro de erro
    // ======================================
    header("Location: formulario.php?erro=1");  // ?erro=1 mostrado em vermelho
    exit();
}