<?php
class Pedido {
    private string $produto;
    private int $quantidade;
    private float $precoUnitario;
    private string $tipoCliente; // 'normal' ou 'premium'
    private const IMPOSTO = 0.08;
    private const DESCONTO_PREMIUM = 0.10;

    public function __construct(string $produto, int $quantidade, float $precoUnitario, string $tipoCliente) {
        $this->produto = $produto;
        $this->quantidade = max(1, $quantidade);
        $this->precoUnitario = max(0, $precoUnitario);
        $this->tipoCliente = strtolower($tipoCliente);
    }

    public function calcularTotalBruto(): float {
        return $this->quantidade * $this->precoUnitario;
    }

    public function calcularDesconto(): float {
        return ($this->tipoCliente === 'premium') 
            ? $this->calcularTotalBruto() * self::DESCONTO_PREMIUM 
            : 0;
    }

    public function calcularImposto(): float {
        return ($this->calcularTotalBruto() - $this->calcularDesconto()) * self::IMPOSTO;
    }

    public function calcularTotalFinal(): float {
        return $this->calcularTotalBruto() - $this->calcularDesconto() + $this->calcularImposto();
    }

    public function exibirDetalhes(): string {
        return "
        <ul>
            <li><strong>Produto:</strong> {$this->produto}</li>
            <li>Quantidade: {$this->quantidade} x R$ " . number_format($this->precoUnitario, 2, ',', '.') . "</li>
            <li>Tipo de Cliente: " . ucfirst($this->tipoCliente) . "</li>
            <li>Subtotal: R$ " . number_format($this->calcularTotalBruto(), 2, ',', '.') . "</li>
            <li>Desconto: - R$ " . number_format($this->calcularDesconto(), 2, ',', '.') . "</li>
            <li>Imposto (8%): + R$ " . number_format($this->calcularImposto(), 2, ',', '.') . "</li>
            <li><strong>Total Final: R$ " . number_format($this->calcularTotalFinal(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}
?>