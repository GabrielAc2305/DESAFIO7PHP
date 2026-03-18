<?php require_once 'Viagem.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Planejador de Viagem</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 650px; margin: 2rem auto; }
        label { display: block; margin: 0.5rem 0; }
        input { padding: 0.3rem; width: 100%; max-width: 300px; }
        ul { background: #e8f5e9; padding: 1rem; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>✈️ Planejador de Viagem</h2>
    <form method="post">
        <label>Origem: <input type="text" name="origem" required></label>
        <label>Destino: <input type="text" name="destino" required></label>
        <label>Distância (km): <input type="number" step="0.1" min="0" name="distancia" required></label>
        <label>Tempo Estimado (horas): <input type="number" step="0.1" min="0.1" name="tempo" required></label>
        <label>Consumo do Veículo (km/L): <input type="number" step="0.1" min="0.1" name="consumo" required></label>
        <button type="submit">Calcular Viagem</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $viagem = new Viagem(
            $_POST['origem'],
            $_POST['destino'],
            (float)$_POST['distancia'],
            (float)$_POST['tempo'],
            (float)$_POST['consumo']
        );
        echo "<h3>🗺️ Resumo da Viagem:</h3>";
        echo $viagem->exibirDetalhes();
        ?>
    <?php endif; ?>
</body>
</html>