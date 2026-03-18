<?php require_once 'Carro.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Análise do Veículo</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 650px; margin: 2rem auto; }
        label { display: block; margin: 0.5rem 0; }
        input, select { padding: 0.3rem; width: 100%; max-width: 300px; }
        ul { background: #fff8e1; padding: 1rem; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>🚗 Dados do Veículo</h2>
    <form method="post">
        <label>Modelo: <input type="text" name="modelo" required></label>
        <label>Combustível: 
            <select name="combustivel" required>
                <option value="etanol">Etanol</option>
                <option value="gasolina">Gasolina</option>
            </select>
        </label>
        <label>Tanque Cheio (litros): <input type="number" step="0.1" min="0" name="tanque" required></label>
        <label>Consumo (km/L): <input type="number" step="0.1" min="0.1" name="consumo" required></label>
        <label>Km Rodados: <input type="number" min="0" name="kmRodados" value="0"></label>
        <button type="submit">Analisar Veículo</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $carro = new Carro(
            $_POST['modelo'],
            $_POST['combustivel'],
            (float)$_POST['tanque'],
            (float)$_POST['consumo'],
            (float)($_POST['kmRodados'] ?? 0)
        );
        echo "<h3>📋 Relatório:</h3>";
        echo $carro->exibirDetalhes();
        ?>
    <?php endif; ?>
</body>
</html>