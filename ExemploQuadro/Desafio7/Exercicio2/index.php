<?php require_once 'Aluno.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Média - Aluno</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 2rem auto; }
        label { display: block; margin: 0.5rem 0; }
        input { padding: 0.3rem; width: 100%; max-width: 300px; }
        ul { background: #f9f9f9; padding: 1rem; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>📊 Avaliação do Aluno</h2>
    <form method="post">
        <label>Nome: <input type="text" name="nome" required></label>
        <label>Disciplina: <input type="text" name="disciplina" required></label>
        <label>Nota 1: <input type="number" step="0.1" min="0" max="10" name="nota1" required></label>
        <label>Nota 2: <input type="number" step="0.1" min="0" max="10" name="nota2" required></label>
        <label>Nota 3: <input type="number" step="0.1" min="0" max="10" name="nota3" required></label>
        <button type="submit">Calcular Média</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $aluno = new Aluno(
            $_POST['nome'],
            $_POST['disciplina'],
            [$_POST['nota1'], $_POST['nota2'], $_POST['nota3']]
        );
        echo "<h3>Resultado:</h3>";
        echo $aluno->exibirDetalhes();
        ?>
    <?php endif; ?>
</body>
</html>