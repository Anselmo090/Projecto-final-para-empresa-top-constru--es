<?php
/**
 * apagarVenda.php - DELETAR VENDA (AJAX do principal.js)
 * DELETE CASCADE: primeiro item_venda → depois vendas
 * Prepared statements + try/catch
 * Recebe POST id do botão ❌ histórico
 */

// ======================================
// HEADER JSON + AUTH
// ======================================
header('Content-Type: application/json; charset=utf-8');
session_start();

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => '❌ Acesso não autorizado']);
    exit;
}

// ======================================
// VALIDAÇÃO POST + ID
// ======================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID da venda inválido']);
    exit;
}

$id = intval($_POST['id']);  // Sanitizado

include "conexaoPrincipal.php";

try {
    // ======================================
    // PASSO 1: DELETAR ITENS (FK venda_id)
    // ======================================
    $stmt = $conexao->prepare("DELETE FROM item_venda WHERE venda_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // ======================================
    // PASSO 2: DELETAR VENDA PRINCIPAL
    // ======================================
    $stmt = $conexao->prepare("DELETE FROM vendas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Sucesso JSON
    echo json_encode([
        'success' => true, 
        'message' => '✅ Venda apagada com sucesso! Página será recarregada.'
    ]);

} catch (Exception $e) {
    // Erro (FK violation, etc.)
    echo json_encode([
        'success' => false, 
        'message' => '❌ Erro ao apagar venda: ' . $e->getMessage()
    ]);
}

mysqli_close($conexao);
?>
