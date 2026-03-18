<?php
class Pessoa {
    private string $nome;
    private float $peso;
    private float $altura;

    public function __construct(string $nome, float $peso, float $altura) {
        $this->nome = $nome;
        $this->peso = max(0, $peso);
        $this->altura = max(0.1, $altura); // evita divisão por zero
    }

    public function calcularIMC(): float {
        return $this->peso / ($this->altura ** 2);
    }

    public function classificarIMC(): array {
        $imc = $this->calcularIMC();
        
        if ($imc < 18.5) {
            return ['classificacao' => 'Abaixo do peso', 'cor' => '#2196F3', 'recomendacao' => 'Procure orientação nutricional'];
        } elseif ($imc < 25) {
            return ['classificacao' => 'Peso normal', 'cor' => '#4CAF50', 'recomendacao' => 'Mantenha hábitos saudáveis'];
        } elseif ($imc < 30) {
            return ['classificacao' => 'Sobrepeso', 'cor' => '#FF9800', 'recomendacao' => 'Considere ajustes na alimentação'];
        } else {
            return ['classificacao' => 'Obesidade', 'cor' => '#F44336', 'recomendacao' => 'Procure acompanhamento médico'];
        }
    }

    public function exibirDetalhes(): string {
        $imc = $this->calcularIMC();
        $classif = $this->classificarIMC();
        
        return "
        <ul>
            <li><strong>Nome:</strong> {$this->nome}</li>
            <li>Peso: " . number_format($this->peso, 1, ',', '.') . " kg</li>
            <li>Altura: " . number_format($this->altura, 2, ',', '.') . " m</li>
            <li><strong>IMC:</strong> " . number_format($imc, 2, ',', '.') . "</li>
            <li style='color: {$classif['cor']}; font-weight: bold;'>
                Classificação: {$classif['classificacao']}
            </li>
            <li><em>💡 {$classif['recomendacao']}</em></li>
        </ul>
        ";
    }
}
?>