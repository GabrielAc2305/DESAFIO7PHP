<?php require_once 'CalculadoraFinanceira.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Simulador de Parcelamento</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 2rem auto; }
        label { display: block; margin: 0.5rem 0; }
        input { padding: 0.3rem; width: 100%; max-width: 300px; }
        ul { background: #fff3e0; padding: 1rem; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>💳 Simulador de Parcelamento</h2>
    <form method="post">
        <label>Valor da Compra (R$): 
            <input type="number" step="0.01" min="0" name="valor" required>
        </label>
        <label>Número de Parcelas: 
            <input type="number" min="1" max="48" name="parcelas" required>
        </label>
        <label>Taxa de Juros Mensal (%): 
            <input type="number" step="0.01" min="0" name="juros" required>
        </label>
        <button type="submit">Simular</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $calc = new CalculadoraFinanceira(
            (float)$_POST['valor'],
            (int)$_POST['parcelas'],
            (float)$_POST['juros'] / 100 // converte % para decimal
        );
        echo "<h3>📊 Resultado:</h3>";
        echo $calc->exibirDetalhes();
        ?>
    <?php endif; ?>
</body>
</html>