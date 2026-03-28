<?php
/**
 * Logout - sair.php
 * Destroi sessão do usuário e redireciona para login
 */

// ======================================
// INÍCIO E DESTRUIÇÃO DA SESSÃO
// ======================================
session_start();
session_destroy();  // Remove todas as variáveis de sessão (logout completo)

// ======================================
// REDIRECIONAMENTO PARA LOGIN
// ======================================
header("Location: formulario.php");  // Volta para página de autenticação
exit();  // Para execução imediatamente
?>
