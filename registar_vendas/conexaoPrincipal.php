<?php
/**
 * Arquivo de conexão principal com o banco de dados MySQL
 * Banco: top_construcoes (sistema Top Construções)
 * Usado por todos os outros arquivos PHP
 */

// ======================================
// CONFIGURAÇÕES DE CONEXÃO
// ======================================
$servidor = "localhost";      // Endereço do servidor MySQL (XAMPP padrão)
$usuario = "root";           // Usuário MySQL (padrão XAMPP)
$senha = "";                 // Senha MySQL (vazia no XAMPP padrão)
$baseDeDados = "top_construcoes";  // Nome do banco de dados do sistema

// ======================================
// ESTABELECER CONEXÃO
// ======================================
$conexao = mysqli_connect($servidor, $usuario, $senha, $baseDeDados);

// ======================================
// VERIFICAÇÃO DE ERRO DE CONEXÃO
// ======================================
if (!$conexao) {
    // Retorna JSON de erro para compatibilidade com AJAX/respostas do sistema
    // Evita die() puro para manter protocolo JSON consistente em todo o sistema
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao conectar com o banco de dados: ' . mysqli_connect_error()
    ], JSON_UNESCAPED_UNICODE);
    exit;  // Para execução imediatamente
}

// ======================================
// NOTA DE USO
// ======================================
/*
Este arquivo é incluído via 'include "conexaoPrincipal.php"' em outros PHPs
NÃO imprime nada aqui - os chamadores esperam JSON puro ou HTML limpo
*/
?>
