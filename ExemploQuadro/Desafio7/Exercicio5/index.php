<?php require_once 'Produto.php'; 
session_start();

// Inicializa produto na sessão se não existir
if (!isset($_SESSION['produto']) && $_SERVER['REQUEST_METHOD'] !== 'POST' || isset($_POST['novo'])) {
    if (isset($_POST['nome'])) {
        $_SESSION['produto'] = new Produto(
            $_POST['nome'],
            (int)$_POST['quantidade'],
            (float)$_POST['valor']
        );
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Controle de Estoque</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 2rem auto; }
        .section { margin: 1.5rem 0; padding: 1rem; background: #f5f5f5; border-radius: 5px; }
        label { display: block; margin: 0.3rem 0; }
        input { padding: 0.3rem; width: 200px; }
        button { margin: 0.3rem 0.3rem 0.3rem 0; padding: 0.4rem 1rem; }
        ul { background: #e8f5e9; padding: 1rem; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>📦 Controle de Estoque</h2>
    
    <!-- Cadastro inicial -->
    <form method="post">
        <div class="section">
            <h3>➕ Novo Produto</h3>
            <label>Nome: <input type="text" name="nome" required></label>
            <label>Quantidade Inicial: <input type="number" min="0" name="quantidade" required></label>
            <label>Valor Unitário: <input type="number" step="0.01" min="0" name="valor" required></label>
            <button type="submit" name="novo">Cadastrar</button>
        </div>
    </form>

    <?php if (isset($_SESSION['produto'])): ?>
        <?php
        $produto = $_SESSION['produto'];
        
        // Processa movimentações
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['novo'])) {
            if (isset($_POST['entrada'])) {
                $produto->entradaEstoque((int)$_POST['qtd_mov']);
            } elseif (isset($_POST['saida'])) {
                if (!$produto->saidaEstoque((int)$_POST['qtd_mov'])) {
                    echo "<p style='color:red'>❌ Quantidade insuficiente em estoque!</p>";
                }
            }
            $_SESSION['produto'] = $produto;
        }
        ?>

        <!-- Exibição -->
        <div class="section">
            <h3>📊 Situação Atual</h3>
            <?= $produto->exibirDetalhes() ?>
        </div>

        <!-- Movimentação -->
        <form method="post" class="section">
            <h3>🔄 Movimentar Estoque</h3>
            <label>Quantidade: <input type="number" min="1" name="qtd_mov" required></label><br>
            <button type="submit" name="entrada">➕ Entrada</button>
            <button type="submit" name="saida">➖ Saída</button>
        </form>
    <?php endif; ?>
</body>
</html>