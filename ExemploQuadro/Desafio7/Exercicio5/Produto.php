<?php
class Produto {
    private string $nome;
    private int $quantidade;
    private float $valorUnitario;

    public function __construct(string $nome, int $quantidade, float $valorUnitario) {
        $this->nome = $nome;
        $this->quantidade = max(0, $quantidade);
        $this->valorUnitario = max(0, $valorUnitario);
    }

    public function entradaEstoque(int $qtd): void {
        if ($qtd > 0) $this->quantidade += $qtd;
    }

    public function saidaEstoque(int $qtd): bool {
        if ($qtd > 0 && $qtd <= $this->quantidade) {
            $this->quantidade -= $qtd;
            return true;
        }
        return false;
    }

    public function getValorTotalEstoque(): float {
        return $this->quantidade * $this->valorUnitario;
    }

    public function getResumo(): string {
        return "Produto: {$this->nome} | Estoque: {$this->quantidade} un";
    }

    public function exibirDetalhes(): string {
        $status = $this->quantidade === 0 ? '⚠️ Esgotado' : ($this->quantidade < 10 ? '🔶 Estoque baixo' : '✅ Em estoque');
        
        return "
        <ul>
            <li><strong>{$this->getResumo()}</strong></li>
            <li>Valor Unitário: R$ " . number_format($this->valorUnitario, 2, ',', '.') . "</li>
            <li>Valor Total em Estoque: <strong>R$ " . number_format($this->getValorTotalEstoque(), 2, ',', '.') . "</strong></li>
            <li style='color: {$this->quantidade === 0 ? "red" : ($this->quantidade < 10 ? "orange" : "green")}'>{$status}</li>
        </ul>
        ";
    }
}

?>