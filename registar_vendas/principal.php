<?php

/**
 * DASHBOARD PRINCIPAL - principal.php
 * Página principal do sistema após login (PROD)
 * 3 seções principais: Produtos | Registar Vendas | Histórico
 * Paginação independente para cada tabela
 * Este é arquivo comentado completo para revisão
 */
session_start();

// ======================================
// SEGURANÇA: BLOQUEIO DE ACESSO DIRETO
// ======================================
if (!isset($_SESSION['usuario'])) {
    header("Location: formulario.php"); // Redireciona para o formulario de login se o usuário não estiver logado
    exit();
}

// ======================================
// PAGINAÇÃO - VENDAS RECENTES (15 itens vai para proxima página)
// ======================================
$pagina_recente = intval($_GET['recent_page'] ?? 1);
if ($pagina_recente < 1) {
    $pagina_recente = 1;
}
$limite_recente = 15;
$deslocamento_recente = ($pagina_recente - 1) * $limite_recente;

// ======================================
// PAGINAÇÃO - HISTÓRICO DE VENDAS (10 itens vai para proxima página)
// ======================================
$pagina_historico = intval($_GET['history_page'] ?? 1);
if ($pagina_historico < 1) {
    $pagina_historico = 1;
}
$limite_historico = 10;
$deslocamento_historico = ($pagina_historico - 1) * $limite_historico;



// ======================================
// PAGINAÇÃO - PRODUTOS (10 itens vai para proxima página)
// ======================================
$pagina_produtos = intval($_GET['products_page'] ?? 1);
if ($pagina_produtos < 1) {
    $pagina_produtos = 1;
}
$limite_produtos = 10;
$deslocamento_produtos = ($pagina_produtos - 1) * $limite_produtos;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sistema de Registo de Vendas - Top Construções</title>
    <link rel="stylesheet" href="principal.css"> <!-- Link do css para o estilo princiapl-->
</head>
<body>

<!-- ====================================== -->
<!-- HEADER COM NAVEGAÇÃO E SAIR -->
<!-- ====================================== -->
<header>
    <h1>Top<span class="color-span">Construções</span> </h1>

<nav>
    <ul>
        <li><a href="principal.php">Página Principal</a></li>
        <li><a href="#produtos">Produtos</a></li>
        <li><a href="#regista_vendas">Registar Vendas</a></li>
        <li><a href="#historico-de-venda">Histórico de Vendas</a></li>
    </ul>
</nav>
<div>
<strong>Bem-vindo, <?php echo $_SESSION['usuario']; ?>!</strong>
<a href="sair.php"><button class="botao-sair">Sair</button></a>
</div>
</header>

<!-- ====================================== -->
<!-- CARDS MISSÃO/VISÃO/VALORES -->
<!-- ====================================== -->

    <div class="cards">
    <div class="card card-vendas">
        <div class="card-informacao">
            <h3 class="texto-de-venda">Visão</h3>
            <p class="par"> Liderança e excelência </p>
        </div>
    </div>

    <div class="card card-transacoes">
        <div class="card-informacoes">
            <h3 class="texto-de-venda">Missão</h3>
            <p class="par">Parcerias Estratégicas</p>
        </div>
    </div>

    <div class="card card-media">
        <div class="card-informacoes">
            <h3 class="texto-de-venda">Valores</h3>
            <p class="par">Compromisso e Inovação</p>
        </div>
    </div>
</div>

    
<!-- ====================================== -->
<!-- SEÇÃO 1: PRODUTOS (Cadastro + Lista paginada)
 * Form → cadastrarProduto.php
 * Tabela paginada com COUNT e LIMIT/OFFSET
 * Mensagens sucesso/erro via GET params
 * ====================================== -->
     <div id="produtos">
        <section class="registar-produtos">
           
            <h2>Cadastrar Novo Produto</h2>
            <!-- Mensagens do cadastrarProduto.php -->
            <?php
            if (isset($_GET['sucesso'])) {
                echo '<p class="mensagem-sucesso" style="color: green; font-weight: bold;">Produto cadastrado com sucesso!</p>';
            } elseif (isset($_GET['erro'])) {
                echo '<p class="mensagem-erro" style="color: red; font-weight: bold;">Verifique os dados e tente novamente (nome, preço > 0, estoque >= 0).</p>';
            }
            ?>
            
            <form id="formProduto" method="post" action="cadastrarProduto.php">
                <label for="nome">Nome do Produto</label>
                <input class="input-campo" type="text" id="nome" name="nome_do_produto" placeholder="Ex: Cimento, Tintas, Mosaico" >
                <label for="preco">Preço Unitário (KZ)</label>
                <input class="input-campo" type="number" id="preco" name="preco_do_produto" placeholder="0" >
                <label for="stock">Quantidade em Stock:</label>
                <input class="input-campo" type="number" id="stock" name="quantidade_estoque" placeholder="0" >
                <button type="submit" class="botao-salvarProduto">Salvar Produto</button>
            </form>
        </section>

        <!-- Tabela de produtos paginada -->
        <section id="lista-de-produtos">
            <h2>Lista de Produtos Cadastrados na Top Construções</h2>
           
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Preço (KZ)</th>
                        <th>Stock</th>
                        <th>Visualização</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    // Conexão direta (pode usar conexaoPrincipal.php em refatoração)
                    $conexao_produtos = mysqli_connect('localhost', 'root', '', 'top_construcoes');
                    if ($conexao_produtos) {
                        // Total para paginação
                        $totalProdutosQuery = mysqli_query($conexao_produtos, "SELECT COUNT(*) AS t FROM produtos");
                        $totalProdutos = 0;
                        if ($totalProdutosQuery) {
                            $totalProdutos = intval(mysqli_fetch_assoc($totalProdutosQuery)['t']);
                        }

                        // Lista paginada ORDER BY nome
                        $consulta_produtos = mysqli_query($conexao_produtos, "SELECT id, nome, preco, estoque FROM produtos ORDER BY nome ASC LIMIT $limite_produtos OFFSET $deslocamento_produtos");
                        if ($consulta_produtos && mysqli_num_rows($consulta_produtos) > 0) {
                            while ($produto = mysqli_fetch_assoc($consulta_produtos)) {
                                echo '<tr>';
                                echo '<td>' . intval($produto['id']) . '</td>';
                                echo '<td>' . htmlspecialchars($produto['nome']) . '</td>';
                                echo '<td>' . number_format($produto['preco'], 2, ',', '.') . '</td>';
                                echo '<td>' . intval($produto['estoque']) . '</td>';
                                echo '<td>' .
                                    '<button class="btn btn3 botao-editar" data-id="' . $produto['id'] . '" title="Editar Produto">✏️</button>' .
                                    '<button class="btn btn2 botao-apagar" data-id="' . $produto['id'] . '" title="Apagar Produto">❌</button>' .
                                    '</td>';
                            }
                        } else {
                            echo '<tr><td colspan="5" style="text-align:center;">Nenhum produto cadastrado.</td></tr>';
                        }

                        $max_paginas_produtos = ($totalProdutos > 0) ? ceil($totalProdutos / $limite_produtos) : 1;
                        mysqli_close($conexao_produtos);
                    } else {
                        echo '<tr><td colspan="5" style="text-align:center; color:red;">Erro de conexão ao listar produtos.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
            <!-- Paginação produtos -->
            <?php
            if (isset($max_paginas_produtos) && $max_paginas_produtos > 1) {
                echo '<div class="paginacao">';
                if ($pagina_produtos > 1) {
                    echo '<a href="?products_page=' . ($pagina_produtos - 1) . '&recent_page=' . $pagina_recente . '&history_page=' . $pagina_historico . '#lista-de-produtos">Anterior</a>';
                }
                for ($i = 1; $i <= $max_paginas_produtos; $i++) {
                    if ($i === $pagina_produtos) {
                        echo '<span class="numero-de-pagina">' . $i . '</span>';
                    } else {
                        echo '<a href="?products_page=' . $i . '&recent_page=' . $pagina_recente . '&history_page=' . $pagina_historico . '#lista-de-produtos">' . $i . '</a>';
                    }
                }
                if ($pagina_produtos < $max_paginas_produtos) {
                    echo '<a href="?products_page=' . ($pagina_produtos + 1) . '&recent_page=' . $pagina_recente . '&history_page=' . $pagina_historico . '#lista-de-produtos">Próximo</a>';
                }
                echo '</div>';
            }
            ?>
        </section>
     </div>

<!-- ====================================== -->
<!-- SEÇÃO 2: REGISTAR VENDAS (AJAX + Form)
 * Form POST → registarVendas.php (JSON response)
 * Lista vendas recentes paginada (JOIN 4 tabelas)
 * Preço auto do produto via data-preco
 * ====================================== -->
<main>
       <section class="sessao-de-registos">
        <div class="caixa">
              <!-- Formulário de venda  -->
            <div class="registar-vendas">
            <h2 id="regista_vendas">Registar Vendas</h2>
            
              <!-- Mensagem de Erro vai aparecer por causa dessa div-->
                 <div id="mensagem-de-erro"></div>


            <form method="POST" id="formulario-de-registo">
                <div class="campo-do-input1">
                    <label for="campo1">Nome do Cliente</label>
                    <input type="text" class="input-campo" name="nome_do_cliente" id="campo1" placeholder="Nome do Cliente" >
                    <span class="erro" id="erro-campo1"></span>
               
                    <label for="campo2">Nome do Produto</label>
                    <select id="campo2" name="nome_do_produto" class="input-campo" style="color:#fff; background-color:transparent;">
                        <option value="" disabled selected style="color:#000;">Selecione o produto</option>
                        <?php
                        $conexaoProdutosVenda = mysqli_connect('localhost', 'root', '', 'top_construcoes');
                        $consultaProdutosVenda = mysqli_query($conexaoProdutosVenda, "SELECT nome, preco FROM produtos ORDER BY nome ASC");
                        while ($linhaProdutoVenda = mysqli_fetch_assoc($consultaProdutosVenda)) {
                            echo '<option value="' . htmlspecialchars($linhaProdutoVenda['nome']) . '" data-preco="' . $linhaProdutoVenda['preco'] . '" style="color:#000;">'
                               . htmlspecialchars($linhaProdutoVenda['nome']) . '</option>';
                        }
                        mysqli_close($conexaoProdutosVenda);
                        ?>
                    </select>
                <span class="erro" id="erro-campo2"></span>
                    
               
                    <label for="campo3">Preço Base (KZ)</label>
                    <input type="number" class="input-campo" name="valor_base" id="campo3" placeholder="0" >
                    <span class="erro" id="erro-campo3"></span>
                
                
                    <label for="campo4">Quantidade de Produto Deseja</label>
                    <input type="number" class="input-campo" name="quantidade_de_produto" id="campo4" placeholder="1" >
                    <span class="erro" id="erro-campo4"></span>

                    <label for="forma_pagamento">Forma de Pagamento</label>
                    <select name="forma_pagamento" id="forma_pagamento" class="input-campo">
                        <option value="" disabled selected class="forma_pagamento">Selecione o pagamento</option>
                        <option value="Dinheiro" class="texto-da-opcao">Dinheiro (Cash)</option>
                        <option value="TPA" texto-da-opcao>Multicaixa (TPA)</option>
                        <option value="Transferência" texto-da-opcao>Transferência</option>
                    </select>
                    <span class="erro" id="erro-forma_pagamento"></span>
                </div>
                <div class="sessao-total">
                    <span class="texto-total">Total da Venda</span>
                    <span class="texto-do-valor"><span class="mostrar-total">0,00</span> KZ</span>
                </div>
                <input type="hidden" name="valor_total" id="input_valor_total">
                <button type="submit" class="botao-confirma">Confirmar Venda</button>
            </form>
                   
        </div>

        <div class="campo-de-venda-recente">
            <h2 class="texto-venda">Vendas Recentes</h2>
                    <table class="tabela-recentes">
                        <thead class="cabeca-da-tabela">
                            <tr class="abertura-da-coluna1">
                                <th>Cliente</th>
                                 <th>Produto</th>
                                   <th>Total</th>
                            </tr>
                        </thead>
                        <tbody id="corpo-da-tabela1">
                             <?php
                             $conexao = mysqli_connect('localhost', 'root', '', 'top_construcoes');
                             $totalRecenteQry = mysqli_query($conexao, "SELECT COUNT(*) AS t FROM vendas");
                             $totalRecente = 0;
                             if ($totalRecenteQry) {
                                 $dadosRecente = mysqli_fetch_assoc($totalRecenteQry);
                                 $totalRecente = intval($dadosRecente['t']);
                             }
                            // JOIN vendas/clientes/item_venda/produtos | ORDER data DESC | paginado
                             $resposta = mysqli_query($conexao, "
                                SELECT c.nome AS cliente, p.nome AS produto, v.total
                                FROM vendas v
                                JOIN clientes c ON v.cliente_id = c.id
                                JOIN item_venda iv ON iv.venda_id = v.id
                                JOIN produtos p ON iv.produto_id = p.id
                                ORDER BY v.data DESC
                                LIMIT $limite_recente OFFSET $deslocamento_recente
                             ");

                             if($resposta && mysqli_num_rows($resposta) > 0){
                                while($linha = mysqli_fetch_assoc($resposta)){
                                    echo '<tr>';
                                    echo '<td>' . htmlspecialchars($linha['cliente']) . '</td>';
                                    echo '<td>' . htmlspecialchars($linha['produto']) . '</td>';
                                    echo '<td>' . number_format($linha['total'], 2, ',', '.') . ' KZ</td>';
                                    echo '</tr>';
                                }
                             } else {
                                    echo '<tr>';
                                    echo '<td colspan="3" style="text-align:center;">Ainda Não Existe Venda Registada</td>';
                                    echo '</tr>';
                             }
                                mysqli_close($conexao);
                                ?>
                                </tbody>
                         </table>

                         <?php
                         $max_paginas_recente = ($totalRecente > 0) ? ceil($totalRecente / $limite_recente) : 1;
                         if ($max_paginas_recente > 1) {
                             echo '<div class="paginacao">';
                             if ($pagina_recente > 1) {
                                 echo '<a href="?recent_page=' . ($pagina_recente - 1) . '&history_page=' . $pagina_historico . '#regista_vendas">Anterior</a>';
                             }
                             for ($i = 1; $i <= $max_paginas_recente; $i++) {
                                 if ($i === $pagina_recente) {
                                     echo '<span class="numero-de-pagina">' . $i . '</span>';
                                 } else {
                                     echo '<a href="?recent_page=' . $i . '&history_page=' . $pagina_historico . '#regista_vendas">' . $i . '</a>';
                                 }
                             }
                             if ($pagina_recente < $max_paginas_recente) {
                                 echo '<a href="?recent_page=' . ($pagina_recente + 1) . '&history_page=' . $pagina_historico . '#regista_vendas">Próximo</a>';
                             }
                             echo '</div>';
                         }
                         ?>
        </div>
    </section>   
    </main>

    <!-- ====================================== -->
<!-- SEÇÃO 3: HISTÓRICO DE VENDAS (pesquisa + ações)
 * JOIN 4 tabelas | paginado | pesquisa JS cliente
 * Botões imprimir/apagar por data-id
 * ====================================== -->
<?php
$conexao = mysqli_connect('localhost', 'root', '', 'top_construcoes');
$totalResultado = mysqli_query($conexao, "SELECT COUNT(*) AS t FROM vendas");
$totalLinhas = 0;
if ($totalResultado) {
    $dadosTotal = mysqli_fetch_assoc($totalResultado);
    $totalLinhas = intval($dadosTotal['t']);
}
$max_paginas_historico = ($totalLinhas > 0) ? ceil($totalLinhas / $limite_historico) : 1;
mysqli_close($conexao);
?>
       <div class="historico-de-vendas">
            <h2 id="historico-de-venda">Histórico de todas as Vendas</h2>

            <!-- Barra de pesquisa (JS filter por cliente) -->
            <form id="pesquisa" class="pesquisar-form">
                <input type="text" id="pesquisar" name="pesquisa" placeholder="Pesquisar histórico de vendas">
                <button type="submit" class="botao-pesquisar">🔍</button>
            </form>
            <table class="tabela-historico">
                <thead class="cabeca-da-tabela">
                    <tr class="abertura-coluna2">
                        <th>Data/Hora</th>
                        <th>Cliente</th>
                        <th>Produto</th>
                        <th>Qtd</th>
                        <th>Preço Uni. (KZ)</th>
                        <th>Total (KZ)</th>
                        <th>Visualização</th>
                    </tr>
                </thead>
                <tbody id="corpo-da-tabela2">
                    <?php
                    $conexao = mysqli_connect('localhost', 'root', '', 'top_construcoes');
                    $resposta2 = mysqli_query($conexao, "
                SELECT 
                    v.id AS venda_id, 
                    v.data, 
                    c.nome AS cliente, 
                    p.nome AS produto,
                    iv.quantidade, 
                    iv.preco, 
                    v.total,
                    v.forma_de_pagamento   -- opcional, mas útil no recibo
                FROM vendas v
                JOIN clientes c ON v.cliente_id = c.id
                JOIN item_venda iv ON iv.venda_id = v.id
                JOIN produtos p ON iv.produto_id = p.id
                ORDER BY v.data DESC
                LIMIT $limite_historico OFFSET $deslocamento_historico
            ");
                    
                    if(mysqli_num_rows($resposta2) > 0){
                        while($linha = mysqli_fetch_assoc($resposta2)){
                            echo '<tr>';
                            echo '<td>' . date('d/m/Y H:i', strtotime($linha['data'])) . '</td>';
                            echo '<td>' . htmlspecialchars($linha['cliente']) . '</td>';
                            echo '<td>' . htmlspecialchars($linha['produto']) . '</td>';
                            echo '<td>' . intval($linha['quantidade']) . '</td>';
                            echo '<td>' . number_format($linha['preco'], 2, ',', '.') . ' KZ</td>';
                            echo '<td>' . number_format($linha['total'], 2, ',', '.') . ' KZ</td>';
                            echo '<td>' .
                            '<button class="btn btn1 botao-imprimir" data-id="' . $linha['venda_id'] . '" title="Imprimir Recibo">🖨️</button> ' .
                            '<button class="btn btn2 botao-apagar"   data-id="' . $linha['venda_id'] . '" title="Apagar Registro">❌</button>' .
                            '</td>';
                        }
                    } else {
                        echo '<tr>';
                        echo '<td colspan="7">Ainda Não Existe Venda Registada</td>';
                        echo '</tr>';
                    }
                    mysqli_close($conexao);
                    ?>
                </tbody>
            </table>
            <?php
            if ($max_paginas_historico > 1) {
                echo '<div class="paginacao">';
                if ($pagina_historico > 1) {
                    echo '<a href="?history_page=' . ($pagina_historico - 1) . '&recent_page=' . $pagina_recente . '#historico-de-venda"> Anterior</a>';
                }
                for ($i = 1; $i <= $max_paginas_historico; $i++) {
                    if ($i === $pagina_historico) {
                        echo '<span class="numero-de-pagina">' . $i . '</span>';
                    } else {
                        echo '<a href="?history_page=' . $i . '&recent_page=' . $pagina_recente . '#historico-de-venda">' . $i . '</a>';
                    }
                }
                if ($pagina_historico < $max_paginas_historico) {
                    echo '<a href="?history_page=' . ($pagina_historico + 1) . '&recent_page=' . $pagina_recente . '#historico-de-venda">Próximo</a>';
                }
                echo '</div>';
            }
            ?>
     </div>
<!-- ====================================== -->
<!-- FOOTER COM ESTATÍSTICAS DINÂMICAS (JS)
 * Total vendas e nº transações do histórico
 * ====================================== -->
     <footer>
        <div class="cards">
    <div class="card card-vendas">
        <h3 class="texto-de-venda">Vendas do Dia</h3>
        <p id="total-vendas" class="par"> 0,00 Kz</p>
    </div>
    <div class="card card-vendas">
        <h3 class="texto-de-venda">Nº de Transações</h3>
        <p id="num-transacoes" class="par">0</p>
    </div>
</div>
<div class="paragrafo-footer">
    <p>Agradecemos por escolher a Top Construções para suas necessidades de construção. Estamos comprometidos em fornecer os melhores produtos e serviços para nossos clientes. Se tiver alguma dúvida ou precisar de assistência, não hesite em entrar em contato conosco. Sua satisfação é nossa prioridade!</p>
    <p>Todos os direitos reservados © 2025-2026 Top Construções</p>
</div>
     </footer>
     
    <script src="principal.js"></script>
    <script src="produto.js"></script>

</body>
</html>
