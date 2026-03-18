<?php
class Aluno {
    private string $nome;
    private string $disciplina;
    private array $notas;

    public function __construct(string $nome, string $disciplina, array $notas) {
        $this->nome = $nome;
        $this->disciplina = $disciplina;
        $this->notas = $this->validarNotas($notas);
    }

    private function validarNotas(array $notas): array {
        foreach ($notas as &$nota) {
            $nota = max(0, min(10, floatval($nota))); // Limita entre 0 e 10
        }
        return $notas;
    }

    public function calcularMedia(): float {
        return array_sum($this->notas) / count($this->notas);
    }

    public function getStatus(): string {
        $media = $this->calcularMedia();
        if ($media >= 7) return 'Aprovado';
        if ($media >= 5) return 'Em Recuperação';
        return 'Reprovado';
    }

    public function getResumo(): string {
        return "Aluno: {$this->nome} | Disciplina: {$this->disciplina}";
    }

    public function exibirDetalhes(): string {
        $media = $this->calcularMedia();
        $status = $this->getStatus();
        $cor = match($status) {
            'Aprovado' => 'green',
            'Em Recuperação' => 'orange',
            'Reprovado' => 'red'
        };

        return "
        <ul>
            <li><strong>{$this->getResumo()}</strong></li>
            <li>Notas: " . implode(' | ', array_map(fn($n) => number_format($n, 1, ',', '.'), $this->notas)) . "</li>
            <li>Média: <strong>" . number_format($media, 2, ',', '.') . "</strong></li>
            <li style='color: {$cor}; font-weight: bold;'>Status: {$status}</li>
        </ul>
        ";
    }
}
?>