<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Não autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

include "conexaoPrincipal.php";

$id = intval($_POST['id']);

try {
    // Verifica se o produto tem vendas registradas
    $stmt = $conexao->prepare("SELECT COUNT(*) as total FROM item_venda WHERE produto_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if ($row['total'] > 0) {
        echo json_encode(['success' => false, 'message' => 'Não é possível apagar. Este produto já tem vendas registadas.']);
        exit;
    }

    // Apaga o produto
    $stmt = $conexao->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => true, 'message' => 'Produto apagado com sucesso!']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao apagar o produto']);
}

mysqli_close($conexao);
?>