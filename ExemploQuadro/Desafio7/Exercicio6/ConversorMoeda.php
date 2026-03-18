<?php
class ConversorMoeda {
    private const MOEDAS = [
        'USD' => ['nome' => 'Dólar Americano', 'simbolo' => '$'],
        'EUR' => ['nome' => 'Euro', 'simbolo' => '€']
    ];
    private float $cotacao;
    private string $moedaDestino;

    public function __construct(string $moedaDestino, float $cotacao) {
        $this->moedaDestino = strtoupper($moedaDestino);
        $this->cotacao = max(0.01, $cotacao);
    }

    public function converterParaMoeda(float $valorReal): float {
        return $valorReal / $this->cotacao;
    }

    public function converterParaReal(float $valorMoeda): float {
        return $valorMoeda * $this->cotacao;
    }

    public function getNomeMoeda(): string {
        return self::MOEDAS[$this->moedaDestino]['nome'] ?? $this->moedaDestino;
    }

    public function getSimbolo(): string {
        return self::MOEDAS[$this->moedaDestino]['simbolo'] ?? '';
    }

    public function exibirConversao(float $valorReal): string {
        $convertido = $this->converterParaMoeda($valorReal);
        $simbolo = $this->getSimbolo();
        
        return "
        <ul>
            <li><strong>Valor em Reais:</strong> R$ " . number_format($valorReal, 2, ',', '.') . "</li>
            <li><strong>Moeda Destino:</strong> {$this->getNomeMoeda()} ({$this->moedaDestino})</li>
            <li><strong>Cotação:</strong> 1 {$this->moedaDestino} = R$ " . number_format($this->cotacao, 4, ',', '.') . "</li>
            <li><strong>Valor Convertido:</strong> {$simbolo} " . number_format($convertido, 2, '.', ',') . "</li>
        </ul>
        ";
    }
}
?>