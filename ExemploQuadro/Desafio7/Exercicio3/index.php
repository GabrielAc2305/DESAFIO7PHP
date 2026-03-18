<?php require_once 'Pedido.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pedido de Compra</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 2rem auto; }
        label { display: block; margin: 0.5rem 0; }
        select, input { padding: 0.3rem; width: 100%; max-width: 300px; }
        ul { background: #f0f8ff; padding: 1rem; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>🧾 Novo Pedido</h2>
    <form method="post">
        <label>Produto: <input type="text" name="produto" required></label>
        <label>Quantidade: <input type="number" min="1" name="quantidade" required></label>
        <label>Preço Unitário: <input type="number" step="0.01" min="0" name="preco" required></label>
        <label>Tipo de Cliente: 
            <select name="tipoCliente" required>
                <option value="normal">Normal</option>
                <option value="premium">Premium (10% desconto)</option>
            </select>
        </label>
        <button type="submit">Calcular Pedido</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $pedido = new Pedido(
            $_POST['produto'],
            (int)$_POST['quantidade'],
            (float)$_POST['preco'],
            $_POST['tipoCliente']
        );
        echo "<h3>Resumo do Pedido:</h3>";
        echo $pedido->exibirDetalhes();
        ?>
    <?php endif; ?>
</body>
</html>