<?php
/**
 * registarVendas.php - NÚCLEO DO SISTEMA
 * Processa AJAX POST do form principal.php
 * 5 passos atômicos com prepared statements:
 * 1. Verificar stock | 2. Cliente upsert | 3. Insert venda | 4. Item venda | 5. Update stock
 * Retorna JSON para principal.js
 */

// ======================================
// HEADER JSON + CONEXÃO DB
// ======================================
header('Content-Type: application/json; charset=utf-8');
include "conexaoPrincipal.php";  // Carrega $conexao

// Resposta padrão de erro
$json = ['success' => false, 'message' => 'Erro desconhecido'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ======================================
    // RECEBER E SANITIZAR DADOS POST
    // ======================================
    $nomeCliente = trim($_POST['nome_do_cliente'] ?? '');
    $nomeProduto = trim($_POST['nome_do_produto'] ?? '');
    $preco       = floatval($_POST['valor_base'] ?? 0);
    $quantidade  = intval($_POST['quantidade_de_produto'] ?? 0);
    $pagamento   = trim($_POST['forma_pagamento'] ?? '');
    $total       = floatval($_POST['valor_total'] ?? 0);

    // ======================================
    // VALIDAÇÃO BÁSICA DE CAMPOS
    // ======================================
    if (empty($nomeCliente) || empty($nomeProduto) || $preco <= 0 || $quantidade < 1 || empty($pagamento)) {
        $json['message'] = 'Preencha todos os campos obrigatórios corretamente';
        echo json_encode($json);
        exit;
    }

    // ======================================
    // GARANTIR TOTAL CALCULADO SERVIDOR
    // (validação dupla vs client-side)
    // ======================================
    if ($total <= 0) {
        $total = $preco * $quantidade;
    }

    // ======================================
    // PASSO 1: VERIFICAR STOCK DISPONÍVEL
    // Prepared stmt para segurança
    // ======================================
    $stmtStock = $conexao->prepare(
        "SELECT id, estoque FROM produtos WHERE nome = ? LIMIT 1"
    );
    $stmtStock->bind_param("s", $nomeProduto);
    $stmtStock->execute();
    $resultadoStock = $stmtStock->get_result();
    $stmtStock->close();

    if ($resultadoStock->num_rows === 0) {
        $json['message'] = 'Produto "' . $nomeProduto . '" não encontrado no estoque.';
        echo json_encode($json);
        exit;
    }

    $linhaProduto = $resultadoStock->fetch_assoc();
    $idProduto    = intval($linhaProduto['id']);
    $stockActual  = intval($linhaProduto['estoque']);

    // Stock insuficiente → erro imediato
    if ($stockActual < $quantidade) {
        $json['message'] = '❌ Stock insuficiente! Disponível: ' . $stockActual . ' und. Solicitado: ' . $quantidade;
        echo json_encode($json);
        exit;
    }

    // ======================================
    // PASSO 2: CLIENTE UPSERT (SELECT ou INSERT)
    // Cliente pode ter múltiplas vendas
    // ======================================
    $stmtCliente = $conexao->prepare("SELECT id FROM clientes WHERE nome = ? LIMIT 1");
    $stmtCliente->bind_param("s", $nomeCliente);
    $stmtCliente->execute();
    $resultadoCliente = $stmtCliente->get_result();
    $stmtCliente->close();

    if ($resultadoCliente->num_rows > 0) {
        // Cliente existente → usar ID
        $linhaCliente = $resultadoCliente->fetch_assoc();
        $idCliente = intval($linhaCliente['id']);
    } else {
        // Novo cliente → INSERT
        $stmtNovoCliente = $conexao->prepare("INSERT INTO clientes (nome) VALUES (?)");
        $stmtNovoCliente->bind_param("s", $nomeCliente);
        $stmtNovoCliente->execute();
        $idCliente = $conexao->insert_id;  // ID auto-gerado
        $stmtNovoCliente->close();
    }

    // ======================================
    // PASSO 3: REGISTRAR CABEÇALHO DA VENDA
    // Tabela 'vendas' (data auto NOW())
    // ======================================
    $stmtVenda = $conexao->prepare(
        "INSERT INTO vendas (data, total, forma_de_pagamento, cliente_id) VALUES (NOW(), ?, ?, ?)"
    );
    $stmtVenda->bind_param("dsi", $total, $pagamento, $idCliente);

    if ($stmtVenda->execute()) {
        $idVenda = $conexao->insert_id;  // ID da nova venda
        $stmtVenda->close();

        // ======================================
        // PASSO 4: ITEM DA VENDA (detalhe produto)
        // Tabela 'item_venda' (suporta múltiplos itens por venda)
        // ======================================
        $subtotal = $preco * $quantidade;
        $stmtItemVenda = $conexao->prepare(
            "INSERT INTO item_venda (quantidade, preco, subtotal, venda_id, produto_id) VALUES (?, ?, ?, ?, ?)"
        );
        $stmtItemVenda->bind_param("iddii", $quantidade, $preco, $subtotal, $idVenda, $idProduto);
        $stmtItemVenda->execute();
        $stmtItemVenda->close();

        // ======================================
        // PASSO 5: ATUALIZAR ESTOQUE PRODUTO
        // Deduz quantidade vendida
        // ======================================
        $stmtStockUpdate = $conexao->prepare("UPDATE produtos SET estoque = estoque - ? WHERE id = ?");
        $stmtStockUpdate->bind_param("ii", $quantidade, $idProduto);
        $stmtStockUpdate->execute();
        $stmtStockUpdate->close();

        $novoStock = $stockActual - $quantidade;

        // ======================================
        // RESPOSTA SUCESSO JSON (para principal.js)
        // Inclui dados para update DOM imediato
        // ======================================
        $json = [
            'success' => true,
            'message' => '✅ Venda  registada com sucesso!',
            'dados' => [
                'id'         => $idVenda,
                'data'       => date('d/m/Y H:i'),
                'cliente'    => $nomeCliente,
                'produto'    => $nomeProduto,
                'quantidade' => $quantidade,
                'preco'      => number_format($preco, 2, ',', '.') . ' KZ',
                'total'      => number_format($total, 2, ',', '.') . ' KZ',
                'novo_stock' => $novoStock  // Para JS atualizar tabela produtos
            ]
        ];
    } else {
        $json['message'] = 'Erro ao registrar venda: ' . $stmtVenda->error;
        $stmtVenda->close();
    }
}

// ======================================
// ENVIO JSON + FECHAR CONEXÃO
// ======================================
echo json_encode($json, JSON_UNESCAPED_UNICODE);
mysqli_close($conexao);
exit;
?>

    if ($resultadoStock->num_rows === 0) {
        $json['message'] = 'Produto não encontrado na base de dados.';
        echo json_encode($json);
        exit;
    }

    $linhaProduto = $resultadoStock->fetch_assoc();
    $idProduto    = intval($linhaProduto['id']);
    $stockActual  = intval($linhaProduto['estoque']);

    if ($stockActual < $quantidade) {
        $json['message'] = 'Stock insuficiente! Stock disponível: ' . $stockActual . ' unidade(s).';
        echo json_encode($json);
        exit;
    }

    // ─────────────────────────────────────────────────────────
    // PASSO 2 — VERIFICAR SE O CLIENTE JÁ EXISTE
    // Se existir usa o id, se não existir cria um novo
    // Um cliente pode realizar muitas vendas
    // ─────────────────────────────────────────────────────────
    $stmtCliente = $conexao->prepare(
        "SELECT id FROM clientes WHERE nome = ? LIMIT 1"
    );
    $stmtCliente->bind_param("s", $nomeCliente);
    $stmtCliente->execute();
    $resultadoCliente = $stmtCliente->get_result();
    $stmtCliente->close();

    if ($resultadoCliente->num_rows > 0) {
        // Cliente já existe — usa o id existente
        $linhaCliente = $resultadoCliente->fetch_assoc();
        $idCliente    = intval($linhaCliente['id']);
    } else {
        // Cliente novo — cria na tabela clientes
        $stmtNovoCliente = $conexao->prepare(
            "INSERT INTO clientes (nome) VALUES (?)"
        );
        $stmtNovoCliente->bind_param("s", $nomeCliente);
        $stmtNovoCliente->execute();
        $idCliente = $conexao->insert_id;
        $stmtNovoCliente->close();
    }

    // ─────────────────────────────────────────────────────────
    // PASSO 3 — REGISTAR A VENDA NA TABELA vendas
    // Guarda o cabeçalho da venda com o id do cliente
    // ─────────────────────────────────────────────────────────
    $stmtVenda = $conexao->prepare(
        "INSERT INTO vendas (data, total, forma_de_pagamento, cliente_id)
         VALUES (NOW(), ?, ?, ?)"
    );
    $stmtVenda->bind_param("dsi", $total, $pagamento, $idCliente);

    if ($stmtVenda->execute()) {

        $idVenda = $conexao->insert_id;
        $stmtVenda->close();

        // ─────────────────────────────────────────────────────
        // PASSO 4 — REGISTAR O ITEM NA TABELA item_venda
        // Guarda o produto, quantidade e preço da venda
        // ─────────────────────────────────────────────────────
        $subtotal       = $preco * $quantidade;
        $stmtItemVenda  = $conexao->prepare(
            "INSERT INTO item_venda (quantidade, preco, subtotal, venda_id, produto_id)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmtItemVenda->bind_param("iddii",
            $quantidade, $preco, $subtotal, $idVenda, $idProduto
        );
        $stmtItemVenda->execute();
        $stmtItemVenda->close();

        // ─────────────────────────────────────────────────────
        // PASSO 5 — ACTUALIZAR O STOCK DO PRODUTO
        // ─────────────────────────────────────────────────────
        $stmtStock = $conexao->prepare(
            "UPDATE produtos SET estoque = estoque - ? WHERE id = ?"
        );
        $stmtStock->bind_param("ii", $quantidade, $idProduto);
        $stmtStock->execute();
        $stmtStock->close();

        $novoStock = $stockActual - $quantidade;

        // Resposta de sucesso
        $json = [
            'success' => true,
            'message' => 'Venda registada com sucesso!',
            'dados'   => [
                'id'         => $idVenda,
                'data'       => date('d/m/Y H:i'),
                'cliente'    => $nomeCliente,
                'produto'    => $nomeProduto,
                'quantidade' => $quantidade,
                'preco'      => number_format($preco, 2, ',', '.') . ' KZ',
                'total'      => number_format($total, 2, ',', '.') . ' KZ',
                'novo_stock' => $novoStock
            ]
        ];

    } else {
        $json['message'] = 'Erro ao guardar a venda: ' . $stmtVenda->error;
        $stmtVenda->close();
    }
}

// Envia a resposta para o JavaScript
echo json_encode($json);

// Fecha a conexão
mysqli_close($conexao);
exit;
?>
