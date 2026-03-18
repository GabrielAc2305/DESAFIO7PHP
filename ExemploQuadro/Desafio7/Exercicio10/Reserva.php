<?php
class ReservaHotel {
    private string $hospede;
    private int $noites;
    private string $tipoQuarto;
    
    private const PRECOS = [
        'simples' => 120,
        'luxo' => 200,
        'suite' => 350
    ];
    private const DESCONTO_ESTADIA = 0.15; // 15% para >5 noites
    private const MIN_NOITES_DESCONTO = 5;

    public function __construct(string $hospede, int $noites, string $tipoQuarto) {
        $this->hospede = $hospede;
        $this->noites = max(1, $noites);
        $this->tipoQuarto = strtolower($tipoQuarto);
    }

    public function getPrecoDiaria(): float {
        return self::PRECOS[$this->tipoQuarto] ?? self::PRECOS['simples'];
    }

    public function calcularSubtotal(): float {
        return $this->noites * $this->getPrecoDiaria();
    }

    public function calcularDesconto(): float {
        return ($this->noites > self::MIN_NOITES_DESCONTO) 
            ? $this->calcularSubtotal() * self::DESCONTO_ESTADIA 
            : 0;
    }

    public function calcularTotal(): float {
        return $this->calcularSubtotal() - $this->calcularDesconto();
    }

    public function getMensagemBoasVindas(): string {
        $descontoMsg = $this->calcularDesconto() > 0 
            ? "🎉 Você ganhou 15% de desconto por estadia prolongada!" 
            : "✨ Reserve mais de " . self::MIN_NOITES_DESCONTO . " noites e ganhe 15% de desconto!";
        
        return "Bem-vindo, {$this->hospede}! {$descontoMsg}";
    }

    public function exibirDetalhes(): string {
        return "
        <ul>
            <li><strong>👤 Hóspede:</strong> {$this->hospede}</li>
            <li>🛏️ Tipo de Quarto: " . ucfirst($this->tipoQuarto) . "</li>
            <li>📅 Diária: R$ " . number_format($this->getPrecoDiaria(), 2, ',', '.') . "</li>
            <li>🌙 Noites: {$this->noites}</li>
            <li>Subtotal: R$ " . number_format($this->calcularSubtotal(), 2, ',', '.') . "</li>
            <li>Desconto: - R$ " . number_format($this->calcularDesconto(), 2, ',', '.') . "</li>
            <li><strong>💰 Total: R$ " . number_format($this->calcularTotal(), 2, ',', '.') . "</strong></li>
            <li style='background: #e3f2fd; padding: 0.5rem; border-radius: 3px;'>
                {$this->getMensagemBoasVindas()}
            </li>
        </ul>
        ";
    }
}
?>