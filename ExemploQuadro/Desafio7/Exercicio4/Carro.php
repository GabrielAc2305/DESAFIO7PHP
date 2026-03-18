<?php
class Carro {
    private string $modelo;
    private string $combustivel; // 'etanol' ou 'gasolina'
    private float $tanqueCheio;
    private float $consumoKmL;
    private float $kmRodados;
    private const PRECOS = ['etanol' => 5.49, 'gasolina' => 6.89];
    private const KM_REVISAO = 10000;

    public function __construct(string $modelo, string $combustivel, float $tanqueCheio, float $consumoKmL, float $kmRodados = 0) {
        $this->modelo = $modelo;
        $this->combustivel = strtolower($combustivel);
        $this->tanqueCheio = max(0, $tanqueCheio);
        $this->consumoKmL = max(0.1, $consumoKmL);
        $this->kmRodados = max(0, $kmRodados);
    }

    public function calcularAutonomia(): float {
        return $this->tanqueCheio * $this->consumoKmL;
    }

    public function getCustoPorKm(): float {
        $precoLitro = self::PRECOS[$this->combustivel] ?? 6.89;
        return $precoLitro / $this->consumoKmL;
    }

    public function precisaRevisao(): bool {
        return $this->kmRodados >= self::KM_REVISAO;
    }

    public function getKmParaRevisao(): int {
        return max(0, self::KM_REVISAO - $this->kmRodados);
    }

    public function exibirDetalhes(): string {
        $revisao = $this->precisaRevisao() 
            ? "⚠️ Revisão vencida!" 
            : "✅ Próxima revisão em {$this->getKmParaRevisao()} km";
        
        $cor = $this->precisaRevisao() ? "red" : "green";

        return "
        <ul>
            <li><strong>Modelo:</strong> {$this->modelo}</li>
            <li>Combustível: " . ucfirst($this->combustivel) . " (R$ " . number_format(self::PRECOS[$this->combustivel], 2, ',', '.') . "/L)</li>
            <li>Autonomia com tanque cheio: <strong>" . number_format($this->calcularAutonomia(), 1, ',', '.') . " km</strong></li>
            <li>Custo por km rodado: R$ " . number_format($this->getCustoPorKm(), 2, ',', '.') . "</li>
            <li>Quilometragem atual: {$this->kmRodados} km</li>
            <li style='color: {$cor}'>{$revisao}</li>
        </ul>
        ";
    }
}
?>