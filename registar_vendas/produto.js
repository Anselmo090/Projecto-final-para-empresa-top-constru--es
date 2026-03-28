// Notificação ao cadastrar produto
// Este script verifica os parâmetros da URL e exibe a mensagem correspondente
document.addEventListener('DOMContentLoaded', function () {

    const parametrosURL = new URLSearchParams(window.location.search);
    const areaDeMensagem = document.querySelector('.registar-produtos');

    if (!areaDeMensagem) return;

    // Remove mensagem antiga se existir
    const mensagemAnterior = areaDeMensagem.querySelector('.notificacao-produto');
    if (mensagemAnterior) mensagemAnterior.remove();

    let notificacao = null;

    if (parametrosURL.has('sucesso')) {
        notificacao = document.createElement('div');
        notificacao.textContent = '✅ Produto cadastrado com sucesso!';
        notificacao.style.backgroundColor = '#d4edda';
        notificacao.style.color = '#155724';
        notificacao.style.padding = '12px 20px';
        notificacao.style.borderRadius = '8px';
        notificacao.style.fontWeight = 'bold';
        notificacao.style.textAlign = 'center';
        notificacao.style.marginBottom = '15px';
        notificacao.style.fontSize = '15px';
        notificacao.style.border = '1px solid #c3e6cb';

    } else if (parametrosURL.has('erro')) {
        notificacao = document.createElement('div');
        notificacao.textContent = '❌ Verifique os dados e tente novamente (nome, preço > 0, estoque >= 0).';
        notificacao.style.backgroundColor = '#f8d7da';
        notificacao.style.color = '#721c24';
        notificacao.style.padding = '12px 20px';
        notificacao.style.borderRadius = '8px';
        notificacao.style.fontWeight = 'bold';
        notificacao.style.textAlign = 'center';
        notificacao.style.marginBottom = '15px';
        notificacao.style.fontSize = '15px';
        notificacao.style.border = '1px solid #f5c6cb';
    }

    if (notificacao) {
        notificacao.className = 'notificacao-produto';
        const formularioProduto = document.querySelector('#formProduto');
        areaDeMensagem.insertBefore(notificacao, formularioProduto);

        // Desaparece automaticamente após 4 segundos
        setTimeout(() => {
            notificacao.remove();
        }, 4000);
    }
});
