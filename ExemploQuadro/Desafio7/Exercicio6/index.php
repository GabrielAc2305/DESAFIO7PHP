<?php require_once 'ConversorMoeda.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Moedas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 2rem auto; }
        label { display: block; margin: 0.5rem 0; }
        input, select { padding: 0.3rem; width: 100%; max-width: 300px; }
        ul { background: #e3f2fd; padding: 1rem; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>💱 Conversor BRL → Moeda Estrangeira</h2>
    <form method="post">
        <label>Valor em Reais (R$): 
            <input type="number" step="0.01" min="0" name="valor" required>
        </label>
        <label>Moeda Destino: 
            <select name="moeda" required>
                <option value="USD">Dólar Americano (USD)</option>
                <option value="EUR">Euro (EUR)</option>
            </select>
        </label>
        <label>Cotação Atual (1 moeda = R$): 
            <input type="number" step="0.0001" min="0.01" name="cotacao" required>
        </label>
        <button type="submit">Converter</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $conversor = new ConversorMoeda($_POST['moeda'], (float)$_POST['cotacao']);
        echo "<h3>Resultado:</h3>";
        echo $conversor->exibirConversao((float)$_POST['valor']);
        ?>
    <?php endif; ?>
</body>
</html>