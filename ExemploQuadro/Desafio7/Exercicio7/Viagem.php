<?php
class Viagem {
    private string $origem;
    private string $destino;
    private float $distanciaKm;
    private float $tempoHoras;
    private float $consumoVeiculo; // km/l
    private const PRECO_COMBUSTIVEL = 6.89; // gasolina

    public function __construct(string $origem, string $destino, float $distanciaKm, float $tempoHoras, float $consumoVeiculo) {
        $this->origem = $origem;
        $this->destino = $destino;
        $this->distanciaKm = max(0, $distanciaKm);
        $this->tempoHoras = max(0.1, $tempoHoras);
        $this->consumoVeiculo = max(0.1, $consumoVeiculo);
    }

    public function calcularVelocidadeMedia(): float {
        return $this->distanciaKm / $this->tempoHoras;
    }

    public function calcularConsumoEstimado(): float {
        return $this->distanciaKm / $this->consumoVeiculo;
    }

    public function calcularCustoViagem(): float {
        return $this->calcularConsumoEstimado() * self::PRECO_COMBUSTIVEL;
    }

    public function exibirDetalhes(): string {
        return "
        <ul>
            <li><strong>Rota:</strong> {$this->origem} → {$this->destino}</li>
            <li>Distância: {$this->distanciaKm} km</li>
            <li>Tempo Estimado: " . number_format($this->tempoHoras, 1, ',', '.') . " horas</li>
            <li>Velocidade Média: <strong>" . number_format($this->calcularVelocidadeMedia(), 1, ',', '.') . " km/h</strong></li>
            <li>Consumo do Veículo: {$this->consumoVeiculo} km/L</li>
            <li>Combustível Estimado: " . number_format($this->calcularConsumoEstimado(), 2, ',', '.') . " L</li>
            <li><strong>Custo da Viagem: R$ " . number_format($this->calcularCustoViagem(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}
?>