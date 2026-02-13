<?php

class RotinaTreino {

    private $treino;
    private $exercicio;
    private $series;
    private $status;

    // Método construtor
    public function __construct($t, $exe, $s) {
        $this->treino = $t;
        $this->exercicio = $exe;
        $this->series = $s;
        $this->status = False;
    }

    // Método para Marcar o treino como Finalizado
    public function marcarComoConcluido() {
        $this->status = True; // Corrigido para 'true' em minúsculas
        echo "Treino Concluído com Sucesso! Volte para Casa e Vá Descansar :)" . "<br>";
    }

    // Método para Imprimir as Informações do Treino
    public function exibirTreino() {
        if ($this->status === True) {
            $statusTexto = "Concluído";
        } else if ($this->status === False) {
            $statusTexto = "Pendente";
        }

        echo "<h3>Exercício:</h3>" . "{$this->exercicio}" . "<br>";
        echo "Séries/Repetições: {$this->series}" . "<br>";
        echo "Status: {$statusTexto}" . "<br>";
        echo "<hr>";
    }

    // Método para Imprimir o Treino do Dia
    public function diaTreino(){
        if($this->status === false) { // Corrigido para comparação (===)
            echo "<h1> Treino Respectivo: {$this->treino}</h1>";
        }
    }
}

// Exemplo de uso
$exe1 = new RotinaTreino("Peito e Ombro", "Supino Reto com Halter", "3x12");
$exe2 = new RotinaTreino("Peito e Ombro", "Crucifixo", "3x15");
$exe3 = new RotinaTreino("Peito e Ombro", "Cross-Over na Polia Alta", "4x10");
$exe4 = new RotinaTreino("Peito e Ombro", "Desenvolvimento com Halter", "3x12");
$exe5 = new RotinaTreino("Peito e Ombro", "Elevação Lateral na Polia", "3x12");

// Exibindo o treino do dia
$exe1->diaTreino();

// Exibindo informações dos treinos
$exe1->exibirTreino();
$exe2->exibirTreino();
$exe3->exibirTreino();
$exe4->exibirTreino();
$exe5->exibirTreino();

/*

Marcando um treino como concluído
 $exe1->marcarComoConcluido();

// Exibindo informações atualizadas
 echo "<h3>Após marcar como concluído:</h3>";
 $exe1->exibirTreino();

*/
