<?php
session_start();

// Bloqueia acesso direto
if (!isset($_SESSION['usuario'])) {
    header("Location: formulario.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID da venda inválido!";
    exit();
}

$id = intval($_GET['id']);

include "conexaoPrincipal.php";

$query = "
    SELECT 
        v.id, 
        v.data, 
        v.total, 
        v.forma_de_pagamento,
        c.nome AS cliente,
        p.nome AS produto,
        iv.quantidade,
        iv.preco
    FROM vendas v
    JOIN clientes c ON v.cliente_id = c.id
    JOIN item_venda iv ON iv.venda_id = v.id
    JOIN produtos p ON iv.produto_id = p.id
    WHERE v.id = ?
";

$stmt = $conexao->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$linha = $result->fetch_assoc();

if (!$linha) {
    echo "Venda não encontrada!";
    exit();
}

$stmt->close();
mysqli_close($conexao);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Recibo #<?= $linha['id'] ?> - Top Construções</title>

    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #05021a;
            padding: 20px; 
        }
        .recibo {
            max-width: 420px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border: 2px solid #E67E24;
            box-shadow: 0 0 15px #d86b0b;
        }
        h1 { 
            text-align: center; 
            color: #E67E24; 
            margin-bottom: 5px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 15px 0; 
        }
        th, td { 
            padding: 8px; 
            text-align: left; 
            border-bottom: 1px solid #ddd; 
        }
        .total { 
            font-size: 18px; 
            font-weight: bold; 
            text-align: right; 
            color: #E67E24; 
        }
        .rodape { 
            text-align: center; 
            margin-top: 30px; 
            font-size: 14px; 
        }
        @media print {
            body { 
                background: white; 
            }
            .recibo { 
                box-shadow: none;
                 border: 2px solid #000; 
                 
                 
                 
                }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="recibo">
        
        <h1>Top Construções</h1>
        <p style="text-align:center; font-size:18px; font-weight:bold; text-transform:uppercase; color:#E67E24">Recibo de Venda</p>
        
        <p><strong>Data/Hora:</strong> <?= date('d/m/Y H:i', strtotime($linha['data'])) ?></p>
        <p><strong>Cliente:</strong> <?= htmlspecialchars($linha['cliente']) ?></p>
        
        <table>
            <tr><th>Produto</th><td><?= htmlspecialchars($linha['produto']) ?></td></tr>
            <tr><th>Quantidade</th><td><?= $linha['quantidade'] ?></td></tr>
            <tr><th>Preço Unitário</th><td><?= number_format($linha['preco'], 2, ',', '.') ?> KZ</td></tr>
            <tr><th>Total da Venda</th><td class="total"><?= number_format($linha['total'], 2, ',', '.') ?> KZ</td></tr>
        </table>
        
        <p><strong>Forma de Pagamento:</strong> <?= htmlspecialchars($linha['forma_de_pagamento'] ?? 'Não informado') ?></p>
        
        <div class="rodape">
            <p>Recibo Nº <?= $linha['id'] ?></p>
            <p>O presente sistema foi desenvolvido pelos estudantes finalistas do curso de Técnico de Informática Do IPP GAB do Saber 3.</p>
            <p>Obrigado por escolher a Top Construções!</p>
        </div>
    </div>
</body>
</html>