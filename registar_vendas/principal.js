/**
 * principal.js - JavaScript Principal do Dashboard
 * Validações form venda, AJAX registarVendas.php, updates DOM, 
 * pesquisa histórico, imprimir/apagar vendas, estatísticas
 */

/**
 * ======================================
 * SELETORES DOM - ELEMENTOS DO FORM VENDA
 * ======================================
 */
const formulario = document.querySelector("#formulario-de-registo")  // Form AJAX

// Inputs do formulário de venda
const campoCliente = document.querySelector('#campo1')     // Nome cliente
const campoProduto = document.querySelector('#campo2')     // Select produto
const campoPreco = document.querySelector('#campo3')       // Preço unitário
const campoQuantidade = document.querySelector('#campo4')  // Quantidade
const formaPagamento = document.querySelector('#forma_pagamento')  // Pagamento

// Spans de erro validação
const erroCliente = document.querySelector('#erro-campo1')
const erroProduto = document.querySelector('#erro-campo2')
const erroPreco = document.querySelector('#erro-campo3')
const erroQuantidade = document.querySelector('#erro-campo4')
const erroFormaPagamento = document.querySelector('#erro-forma_pagamento')

// Total calculado
const mostrarTotal = document.querySelector('.mostrar-total')      // Display total
const inputValorTotal = document.querySelector('#input_valor_total')  // Hidden para POST

// Tabelas
const tabelaVendasRecentes = document.querySelector("#corpo-da-tabela1")  // Vendas recentes

// FUNÇÕES DE VALIDAÇÃO
function validarNomeDoCliente(){
    let nomeCliente = campoCliente.value.trim()
    erroCliente.textContent = ""

    if(nomeCliente === ""){
        erroCliente.textContent = "Digite o nome do cliente"
        return false
    }

    if(nomeCliente.length < 3){
        erroCliente.textContent = "O Nome do cliente deve ter pelo menos 3 letras"
        return false
    }

    return true
}

function validarNomeDoProduto(){
    let nomeProduto = campoProduto.value.trim()
    erroProduto.textContent = ""

    if(nomeProduto === ""){
        erroProduto.textContent = "Digite o nome do produto"
        return false
    }

    if(nomeProduto.length < 3){
        erroProduto.textContent = "O nome do Produto deve ter pelo menos 3 letras"
        return false
    }

    return true
}

function validarValorBase(){
    let valorBase = campoPreco.value
    erroPreco.textContent = ""

    if(valorBase === ""){
        erroPreco.textContent = "Digite o preço do produto"
        return false
    }

    if(Number(valorBase) <= 0){
        erroPreco.textContent = "Preço deve ser positivo"
        return false
    }

    return true
}

function validarQuantidadeDeProduto(){
    let quantidadeProduto = campoQuantidade.value
    erroQuantidade.textContent = ""

    if(quantidadeProduto === ""){
        erroQuantidade.textContent = "Digite a quantidade"
        return false
    }

    if(Number(quantidadeProduto) <= 0){
        erroQuantidade.textContent = "Quantidade deve ser positiva ou maior que 0"
        return false
    }

    return true
}

function validarFormaDePagamento(){
    erroFormaPagamento.textContent = ""

    if(formaPagamento.value === ""){
        erroFormaPagamento.textContent = "Selecione a forma de pagamento"
        return false
    }

    return true
}

// CALCULAR TOTAL
function calcularTotal(){
    let precoUnitario = Number(campoPreco.value)
    let quantidadeProduto = Number(campoQuantidade.value)

    if(precoUnitario > 0 && quantidadeProduto > 0){
        let totalCalculado = precoUnitario * quantidadeProduto
        mostrarTotal.textContent = totalCalculado.toFixed(2)
        inputValorTotal.value = totalCalculado
    } else {
        mostrarTotal.textContent = "0,00"
        inputValorTotal.value = ""
    }
}

// Atualiza estatísticas no rodapé com base na tabela de histórico
function atualizarCardsDoRodape(){
    const linhasDaTabela = document.querySelectorAll('#corpo-da-tabela2 tr');
    let somaTotal = 0;
    let contadorVendas = 0;

    linhasDaTabela.forEach(linhaDaTabela => {
        const celulasDaLinha = linhaDaTabela.querySelectorAll('td');
        if(celulasDaLinha.length >= 6){
            let textoValor = celulasDaLinha[5].textContent.replace(/\s*KZ/, '')
                .replace(/\./g, '')
                .replace(',', '.');
            let valorNumerico = parseFloat(textoValor) || 0;
            somaTotal = somaTotal + valorNumerico;
            contadorVendas++;
        }
    });
    document.getElementById('total-vendas').textContent = somaTotal.toFixed(2).replace('.', ',') + ' KZ';
    document.getElementById('num-transacoes').textContent = contadorVendas;
}

// ─────────────────────────────────────────────────────────────
// PESQUISA NO HISTÓRICO DE VENDAS
// Filtra as linhas da tabela apenas pelo nome do cliente
// ─────────────────────────────────────────────────────────────
const campoPesquisa = document.querySelector('#pesquisar')
const formularioPesquisa = document.querySelector('#pesquisa')

// Filtra enquanto o admin digita (em tempo real)
if (campoPesquisa) {
    campoPesquisa.addEventListener('input', function () {
        filtrarHistorico()
    })
}

// Impede que o formulário de pesquisa recarregue a página
if (formularioPesquisa) {
    formularioPesquisa.addEventListener('submit', function (evento) {
        evento.preventDefault()
        filtrarHistorico()
    })
}

function filtrarHistorico() {
    // Pega o texto digitado na barra de pesquisa (tudo em minúsculas para comparar)
    const textoPesquisa = campoPesquisa.value.trim().toLowerCase()

    // Pega todas as linhas da tabela do histórico
    const linhasDoHistorico = document.querySelectorAll('#corpo-da-tabela2 tr')

    let linhasVisiveis = 0

    linhasDoHistorico.forEach(function (linha) {
        const celulas = linha.querySelectorAll('td')

        // Pesquisa apenas pela coluna do Cliente (coluna 2 — índice 1)
        const nomeCliente = celulas[1] ? celulas[1].textContent.toLowerCase() : ''
        const textoDaLinha = nomeCliente

        // Se o nome do cliente contiver o texto pesquisado, mostra a linha
        if (textoDaLinha.includes(textoPesquisa)) {
            linha.style.display = '' // Mostra a linha
            linhasVisiveis++
        } else {
            linha.style.display = 'none' // Esconde a linha
        }
    })

    // Se não encontrou nenhum resultado, mostra mensagem
    const mensagemSemResultado = document.querySelector('#mensagem-sem-resultado')

    if (linhasVisiveis === 0 && textoPesquisa !== '') {
        if (!mensagemSemResultado) {
            const tabelaHistorico = document.querySelector('#corpo-da-tabela2')
            const novaLinha = document.createElement('tr')
            novaLinha.id = 'mensagem-sem-resultado'
            novaLinha.innerHTML = '<td colspan="7" style="text-align:center; color:#E67E24; font-weight:bold; padding:15px;">Nenhuma venda encontrada para o cliente "' + campoPesquisa.value + '"</td>'
            tabelaHistorico.appendChild(novaLinha)
        }
    } else {
        if (mensagemSemResultado) {
            mensagemSemResultado.remove()
        }
    }
}

// ─────────────────────────────────────────────────────────────
// ACTUALIZAR O STOCK NA TABELA DE PRODUTOS (visualmente)
// ─────────────────────────────────────────────────────────────
function actualizarStockNaTela(nomeProduto, novoStock) {
    const linhasDeProdutos = document.querySelectorAll('#lista-de-produtos tbody tr')

    linhasDeProdutos.forEach(function (linha) {
        const celulaNome  = linha.querySelectorAll('td')[1]
        const celulaStock = linha.querySelectorAll('td')[3]

        if (celulaNome && celulaNome.textContent.trim() === nomeProduto) {
            celulaStock.textContent = novoStock

            if (novoStock <= 5) {
                celulaStock.style.color      = 'red'
                celulaStock.style.fontWeight = 'bold'
            } else {
                celulaStock.style.color      = ''
                celulaStock.style.fontWeight = ''
            }
        }
    })
}

function adicionarVendaNaTela(dadosDaVenda, modoOffline = false){
    const tabelaHistorico = document.querySelector('#corpo-da-tabela2')
    if(tabelaHistorico){
        const novaLinhaHistorico = document.createElement('tr')
        novaLinhaHistorico.innerHTML = `
            <td>${dadosDaVenda.data}${modoOffline ? ' (offline)' : ''}</td>
            <td>${dadosDaVenda.cliente}</td>
            <td>${dadosDaVenda.produto}</td>
            <td>${dadosDaVenda.quantidade}</td>
            <td>${dadosDaVenda.preco}</td>
            <td>${dadosDaVenda.total}</td>
            <td>
                <button class="btn btn1 botao-imprimir" title="Imprimir Recibo">🖨️</button>
                <button class="btn btn2 botao-apagar" title="Apagar Registro">❌</button>
            </td>
        `
        tabelaHistorico.insertBefore(novaLinhaHistorico, tabelaHistorico.firstChild)
    }

    if(tabelaVendasRecentes){
        const novaLinhaRecente = document.createElement('tr')
        novaLinhaRecente.innerHTML = `
            <td>${dadosDaVenda.cliente}</td>
            <td>${dadosDaVenda.produto}</td>
            <td>${dadosDaVenda.total}</td>
        `
        tabelaVendasRecentes.insertBefore(novaLinhaRecente, tabelaVendasRecentes.firstChild)
    }

    atualizarCardsDoRodape()
}

// Preenche o preço automaticamente ao selecionar o produto
campoProduto.addEventListener('change', function () {
    const opcaoSelecionada = campoProduto.options[campoProduto.selectedIndex];
    const precoAutomatico = opcaoSelecionada.getAttribute('data-preco');
    if (precoAutomatico) {
        campoPreco.value = precoAutomatico;
        calcularTotal();
    }
})

// Validação enquanto digita
campoCliente.addEventListener('input', validarNomeDoCliente)
campoProduto.addEventListener('input', validarNomeDoProduto)
campoPreco.addEventListener('input', validarValorBase)
campoQuantidade.addEventListener('input', validarQuantidadeDeProduto)
formaPagamento.addEventListener('change', validarFormaDePagamento)

campoPreco.addEventListener("input", calcularTotal)
campoQuantidade.addEventListener("input", calcularTotal)

// PARTE DO ENVIO DO FORMULÁRIO: Quando clica em Confirmar Venda
formulario.addEventListener('submit', function(eventoSubmit) {

    eventoSubmit.preventDefault()

    let clienteValido    = validarNomeDoCliente()
    let produtoValido    = validarNomeDoProduto()
    let precoValido      = validarValorBase()
    let quantidadeValida = validarQuantidadeDeProduto()
    let pagamentoValido  = validarFormaDePagamento()

    if(!clienteValido || !produtoValido || !precoValido || !quantidadeValida || !pagamentoValido){
        return
    }

    if (!inputValorTotal.value || Number(inputValorTotal.value) <= 0) {
        const precoCalculado      = Number(campoPreco.value) || 0
        const quantidadeCalculada = Number(campoQuantidade.value) || 0
        const totalCalculado      = precoCalculado * quantidadeCalculada
        inputValorTotal.value     = totalCalculado.toFixed(2)
        mostrarTotal.textContent  = totalCalculado.toFixed(2)
    }

    let dadosFormulario = new FormData(formulario)

    fetch('registarVendas.php', {
        method: 'POST',
        body: dadosFormulario
    })
    .then(respostaServidor => {
        if (!respostaServidor.ok) {
            throw new Error(`HTTP ${respostaServidor.status} ${respostaServidor.statusText}`)
        }
        return respostaServidor.text()
    })
    .then(textoResposta => {
        let respostaJSON;
        try {
            respostaJSON = JSON.parse(textoResposta)
        } catch (erroJSON) {
            throw new Error('Servidor retornou resposta inválida: ' + textoResposta.slice(0, 250))
        }

        let mensagemResultado = document.createElement('p')
        mensagemResultado.style.padding      = '10px'
        mensagemResultado.style.margin       = '10px 0'
        mensagemResultado.style.borderRadius = '5px'
        mensagemResultado.style.textAlign    = 'center'
        mensagemResultado.style.fontWeight   = 'bold'

        if (respostaJSON.success) {
            mensagemResultado.style.backgroundColor = '#e7eee8'
            mensagemResultado.style.color           = 'green'
            mensagemResultado.textContent           = respostaJSON.message

            adicionarVendaNaTela(respostaJSON.dados)

            actualizarStockNaTela(
                respostaJSON.dados.produto,
                respostaJSON.dados.novo_stock
            )

            formulario.reset()
            mostrarTotal.textContent = '0,00'
            inputValorTotal.value    = ''

            atualizarCardsDoRodape()

        } else {
            mensagemResultado.style.backgroundColor = '#ebe4e4'
            mensagemResultado.style.color           = 'red'
            mensagemResultado.textContent           = respostaJSON.message || 'Erro ao guardar o registo'
        }

        let areaDeMensagem   = document.querySelector('.registar-vendas')
        let mensagemAnterior = areaDeMensagem.querySelector('.mensagem-simples')
        if(mensagemAnterior) mensagemAnterior.remove()

        mensagemResultado.className = 'mensagem-simples'
        areaDeMensagem.insertBefore(mensagemResultado, formulario)

        setTimeout(() => {
            mensagemResultado.remove()
        }, 5000)
    })
    .catch(erroRequisicao => {
        console.error('Erro na comunicação com o servidor:', erroRequisicao)

        let mensagemErro = document.createElement('p')
        mensagemErro.style.color      = 'red'
        mensagemErro.style.fontWeight = 'bold'
        mensagemErro.textContent      = 'Não foi possível comunicar com o servidor. Verifique se o XAMPP está activo.'
        document.querySelector('.registar-vendas').insertBefore(mensagemErro, formulario)
        setTimeout(() => {
            mensagemErro.remove()
        }, 10000)
    })
})

// no carregamento da página já calculamos os cards do rodapé
atualizarCardsDoRodape()



// ====================== IMPRIMIR E APAGAR VENDAS ======================

document.addEventListener('DOMContentLoaded', function() {

    // === IMPRIMIR RECIBO ===
    document.querySelectorAll('.botao-imprimir').forEach(function(botao) {
        botao.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            if (id) {
                window.open('imprimirRecibo.php?id=' + id, '_blank');
            }
        });
    });

    // === APAGAR VENDA ===
    document.querySelectorAll('.botao-apagar').forEach(function(botao) {
        botao.addEventListener('click', function() {
            const id = this.getAttribute('data-id');

            if (confirm('⚠️ Admin, tens certeza que deseja apagar esta venda?\n\n Esta ação não pode ser cancelad!')) {
                
                fetch('apagarVenda.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'id=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload(); // Atualiza a página para mostrar as mudanças
                    } else {
                        alert('Erro: ' + (data.message || 'Não foi possível apagar a venda'));
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    alert('Erro de conexão com o servidor');
                });
            }
        });
    });
});

// ====================== EDITAR E APAGAR PRODUTOS ======================

document.addEventListener('DOMContentLoaded', function() {

    // === APAGAR PRODUTO ===
    document.querySelectorAll('.botao-apagar').forEach(function(botao) {
        botao.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            
            if (confirm('Tem certeza que deseja apagar este produto?\n\nEsta ação não pode ser desfeita!')) {
                fetch('apagarProduto.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + id
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload(); // Atualiza a lista de produtos
                    } else {
                        alert('Erro: ' + data.message);
                    }
                })
                .catch(() => alert('Erro de conexão com o servidor'));
            }
        });
    });

    // === EDITAR PRODUTO ===
    document.querySelectorAll('.botao-editar').forEach(function(botao) {
        botao.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            
            // Pega os dados da linha atual
            const linha = this.parentElement.parentElement;
            const nomeAtual = linha.cells[1].textContent.trim();
            const precoAtual = linha.cells[2].textContent.trim().replace(/[^0-9,]/g, '').replace(',', '.');
            const estoqueAtual = linha.cells[3].textContent.trim();

            // Pede novos valores
            const novoNome = prompt("Nome do Produto:", nomeAtual);
            if (novoNome === null) return; // Cancelou

            const novoPreco = parseFloat(prompt("Preço Unitário (KZ):", precoAtual));
            if (isNaN(novoPreco) || novoPreco <= 0) {
                alert("Preço inválido!");
                return;
            }

            const novoEstoque = parseInt(prompt("Quantidade em Stock:", estoqueAtual));
            if (isNaN(novoEstoque) || novoEstoque < 0) {
                alert("Stock inválido!");
                return;
            }

            // Envia para atualizar
            fetch('editarProduto.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${id}&nome=${encodeURIComponent(novoNome)}&preco=${novoPreco}&estoque=${novoEstoque}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Erro: ' + data.message);
                }
            })
            .catch(() => alert('Erro de conexão'));
        });
    });
});