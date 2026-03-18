<?php require_once 'ReservaHotel.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Reserva de Hotel</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 650px; margin: 2rem auto; }
        label { display: block; margin: 0.5rem 0; }
        input, select { padding: 0.3rem; width: 100%; max-width: 300px; }
        ul { background: #e0f7fa; padding: 1rem; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>🏨 Reserva de Hospedagem</h2>
    <form method="post">
        <label>Nome do Hóspede: <input type="text" name="hospede" required></label>
        <label>Número de Noites: <input type="number" min="1" name="noites" required></label>
        <label>Tipo de Quarto: 
            <select name="tipoQuarto" required>
                <option value="simples">Simples - R$ 120/noite</option>
                <option value="luxo">Luxo - R$ 200/noite</option>
                <option value="suite">Suíte - R$ 350/noite</option>
            </select>
        </label>
        <button type="submit">Calcular Reserva</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $reserva = new ReservaHotel(
            $_POST['hospede'],
            (int)$_POST['noites'],
            $_POST['tipoQuarto']
        );
        echo "<h3>📋 Confirmação:</h3>";
        echo $reserva->exibirDetalhes();
        ?>
    <?php endif; ?>
</body>
</html>