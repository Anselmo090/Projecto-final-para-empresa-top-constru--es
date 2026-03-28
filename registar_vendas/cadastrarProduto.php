<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: formulario.php');
    exit;
}

$nomeDoProduto = trim($_POST['nome_do_produto'] ?? '');
$precoDoProduto = floatval($_POST['preco_do_produto'] ?? 0);
$estoque = intval($_POST['quantidade_estoque'] ?? 0);

if ($nomeDoProduto === '' || $precoDoProduto <= 0 || $estoque < 0) {
    header('Location: principal.php#produtos?erro=1');
    exit;
}

$conexao = mysqli_connect('localhost', 'root', '', 'top_construcoes');
if (!$conexao) {
    die('Erro de conexão: ' . mysqli_connect_error());
}

$inserindoNoBancoDeDados = mysqli_prepare($conexao, "INSERT INTO produtos (nome, preco, estoque) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($inserindoNoBancoDeDados, 'sdi', $nomeDoProduto, $precoDoProduto, $estoque);
mysqli_stmt_execute($inserindoNoBancoDeDados);
mysqli_stmt_close($inserindoNoBancoDeDados);
mysqli_close($conexao);

header('Location: principal.php#produtos?sucesso=1');
exit;