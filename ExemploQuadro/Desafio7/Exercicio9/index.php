<?php require_once 'Pessoa.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de IMC</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 2rem auto; }
        label { display: block; margin: 0.5rem 0; }
        input { padding: 0.3rem; width: 100%; max-width: 300px; }
        ul { background: #f3e5f5; padding: 1rem; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>⚖️ Calculadora de IMC</h2>
    <form method="post">
        <label>Nome: <input type="text" name="nome" required></label>
        <label>Peso (kg): <input type="number" step="0.1" min="0" name="peso" required></label>
        <label>Altura (m): <input type="number" step="0.01" min="0.1" name="altura" required></label>
        <button type="submit">Calcular IMC</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $pessoa = new Pessoa(
            $_POST['nome'],
            (float)$_POST['peso'],
            (float)$_POST['altura']
        );
        echo "<h3>📋 Resultado:</h3>";
        echo $pessoa->exibirDetalhes();
        ?>
    <?php endif; ?>
</body>
</html>