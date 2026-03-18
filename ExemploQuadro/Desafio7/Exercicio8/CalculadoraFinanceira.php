<?php
class CalculadoraFinanceira {
    private float $valorCompra;
    private int $parcelas;
    private float $jurosMensal; // em decimal (ex: 0.02 = 2%)

    public function __construct(float $valorCompra, int $parcelas, float $jurosMensal) {
        $this->valorCompra = max(0, $valorCompra);
        $this->parcelas = max(1, $parcelas);
        $this->jurosMensal = max(0, $jurosMensal);
    }

    public function calcularParcela(): float {
        // Fórmula: parcela = valor * (1 + juro)^n / n (simplificada para juros compostos)
        $fator = pow(1 + $this->jurosMensal, $this->parcelas);
        return ($this->valorCompra * $fator) / $this->parcelas;
    }

    public function calcularTotalPagar(): float {
        return $this->calcularParcela() * $this->parcelas;
    }

    public function calcularJurosPagos(): float {
        return $this->calcularTotalPagar() - $this->valorCompra;
    }

    public function exibirDetalhes(): string {
        $jurosPercentual = $this->jurosMensal * 100;
        
        return "
        <ul>
            <li><strong>Valor da Compra:</strong> R$ " . number_format($this->valorCompra, 2, ',', '.') . "</li>
            <li>Parcelamento: {$this->parcelas}x</li>
            <li>Taxa de Juros: {$jurosPercentual}% ao mês</li>
            <li>Valor da Parcela: R$ " . number_format($this->calcularParcela(), 2, ',', '.') . "</li>
            <li>Total a Pagar: <strong>R$ " . number_format($this->calcularTotalPagar(), 2, ',', '.') . "</strong></li>
            <li style='color: " . ($this->calcularJurosPagos() > 0 ? 'red' : 'green') . "'>
                Juros Pagos: R$ " . number_format($this->calcularJurosPagos(), 2, ',', '.') . "
            </li>
        </ul>
        ";
    }
}
?>