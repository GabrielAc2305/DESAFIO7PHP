<?php require_once 'CalculadoraGeometrica.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Áreas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 650px; margin: 2rem auto; }
        .campo { display: none; margin: 0.5rem 0; }
        .campo.ativo { display: block; }
        label { display: block; margin: 0.3rem 0; }
        input, select { padding: 0.3rem; width: 100%; max-width: 300px; }
        ul { background: #f1f8e9; padding: 1rem; border-radius: 5px; }
    </style>
    <script>
        function mostrarCampos() {
            const figura = document.getElementById('figura').value;
            document.querySelectorAll('.campo').forEach(el => el.classList.remove('ativo'));
            if (figura === 'quadrado') {
                document.getElementById('campo-lado').classList.add('ativo');
            } else if (figura === 'retangulo') {
                document.getElementById('campo-base').classList.add('ativo');
                document.getElementById('campo-altura').classList.add('ativo');
            } else if (figura === 'circulo') {
                document.getElementById('campo-raio').classList.add('ativo');
            }
        }
        document.addEventListener('DOMContentLoaded', mostrarCampos);
    </script>
</head>
<body>
    <h2>📐 Calculadora de Áreas</h2>
    <form method="post">
        <label>Figura Geométrica: 
            <select id="figura" name="figura" onchange="mostrarCampos()" required>
                <option value="quadrado">Quadrado</option>
                <option value="retangulo">Retângulo</option>
                <option value="circulo">Círculo</option>
            </select>
        </label>
        
        <div id="campo-lado" class="campo">
            <label>Lado: <input type="number" step="0.01" min="0" name="lado"></label>
        </div>
        <div id="campo-base" class="campo">
            <label>Base: <input type="number" step="0.01" min="0" name="base"></label>
        </div>
        <div id="campo-altura" class="campo">
            <label>Altura: <input type="number" step="0.01" min="0" name="altura"></label>
        </div>
        <div id="campo-raio" class="campo">
            <label>Raio: <input type="number" step="0.01" min="0" name="raio"></label>
        </div>
        
        <button type="submit">Calcular Área</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $figura = $_POST['figura'];
        $medidas = [];
        
        if ($figura === 'quadrado') $medidas = [$_POST['lado']];
        elseif ($figura === 'retangulo') $medidas = [$_POST['base'], $_POST['altura']];
        elseif ($figura === 'circulo') $medidas = [$_POST['raio']];
        
        $calc = new CalculadoraGeometrica($figura, $medidas);
        echo "<h3>📊 Resultado:</h3>";
        echo $calc->exibirDetalhes();
        ?>
    <?php endif; ?>
</body>
</html>