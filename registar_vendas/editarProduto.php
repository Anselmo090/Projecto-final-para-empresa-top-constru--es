<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Não autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    exit;
}

$id       = intval($_POST['id']);
$nome     = trim($_POST['nome'] ?? '');
$preco    = floatval($_POST['preco'] ?? 0);
$estoque  = intval($_POST['estoque'] ?? 0);

if ($nome === '' || $preco <= 0 || $estoque < 0) {
    echo json_encode(['success' => false, 'message' => 'Verifique os dados: nome, preço > 0, estoque >= 0']);
    exit;
}

include "conexaoPrincipal.php";

$stmt = $conexao->prepare("UPDATE produtos SET nome = ?, preco = ?, estoque = ? WHERE id = ?");
$stmt->bind_param("sdii", $nome, $preco, $estoque, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Produto atualizado com sucesso!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao atualizar o produto']);
}

$stmt->close();
mysqli_close($conexao);
?>