<?php
class CalculadoraGeometrica {
    private string $figura;
    private array $medidas;

    public function __construct(string $figura, array $medidas) {
        $this->figura = strtolower($figura);
        $this->medidas = array_map(fn($v) => max(0, floatval($v)), $medidas);
    }

    public function calcularArea(): float {
        return match($this->figura) {
            'quadrado' => $this->areaQuadrado(),
            'retangulo' => $this->areaRetangulo(),
            'circulo' => $this->areaCirculo(),
            default => 0
        };
    }

    private function areaQuadrado(): float {
        $lado = $this->medidas[0] ?? 0;
        return $lado ** 2;
    }

    private function areaRetangulo(): float {
        $base = $this->medidas[0] ?? 0;
        $altura = $this->medidas[1] ?? 0;
        return $base * $altura;
    }

    private function areaCirculo(): float {
        $raio = $this->medidas[0] ?? 0;
        return M_PI * ($raio ** 2);
    }

    public function getNomeFigura(): string {
        return match($this->figura) {
            'quadrado' => 'Quadrado',
            'retangulo' => 'Retângulo',
            'circulo' => 'Círculo',
            default => 'Desconhecida'
        };
    }

    public function exibirDetalhes(): string {
        $area = $this->calcularArea();
        $unidade = $this->figura === 'circulo' ? 'π × r²' : 'base × altura';
        
        return "
        <ul>
            <li><strong>Figura:</strong> {$this->getNomeFigura()}</li>
            <li>Fórmula: {$unidade}</li>
            <li>Medidas: " . implode(' | ', array_map(fn($m) => number_format($m, 2, ',', '.'), $this->medidas)) . "</li>
            <li><strong>Área: " . number_format($area, 2, ',', '.') . " unidades²</strong></li>
        </ul>
        ";
    }
}
?>