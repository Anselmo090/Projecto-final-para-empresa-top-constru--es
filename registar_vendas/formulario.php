<?php
/**
 * Página de Login - formulario.php
 * Sistema Top Construções
 * Verifica se usuário já está logado → redireciona para principal.php
 */

// ======================================
// INÍCIO DA SESSÃO E VERIFICAÇÃO DE AUTENTICAÇÃO
// ======================================
session_start();

// Se usuário já estiver logado, redireciona automaticamente para dashboard principal
if (isset($_SESSION['usuario'])) {
    header("Location: principal.php");
    exit();  // Para execução após redirecionamento
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Registo de Vendas - Top Construções</title>
    <!-- Estilos da página de login -->
    <link rel="stylesheet" href="formulario.css">
</head>
<body>
    <!-- ====================================== -->
    <!-- MOSTRAR MENSAGEM DE ERRO (do GET param) -->
    <!-- ====================================== -->
<?php
if (isset($_GET['erro'])) {
    echo "<p style='color:red;'>Os teus dados estão incorretos!</p>";
}
?>
    <!-- ====================================== -->
    <!-- FORMULÁRIO DE LOGIN -->
    <!-- ====================================== -->
    <main>
        <h1>Top Construções</h1>
        <p>Sistema de Registo de Vendas</p>
        <section>
            <!-- Spans para mensagens de erro JS -->
            <span id="erroNome"></span> 
            <span id="erroSenha"></span>
            <!-- Formulário envia para processar.php via POST -->
            <form id="meuformulario" action="processar.php" method="POST">
                <!-- Campo usuário -->
                <input type="text" name="nome" id="nome" class="campo1" placeholder="Nome do Usuário" required autofocus>
                
                <!-- Campo senha (hardcoded: Admin/2204) -->
                <input type="password" name="senha_usuario" id="senha" class="campo2" placeholder="Senha do usuário" required>
                
                <!-- Botão submit -->
                <button type="submit">ENTRAR NO SISTEMA</button>
            </form>
        </section>
    </main>
    
    <!-- Validação client-side antes de enviar -->
    <script src="formulario.js"></script>
</body>
</html>
