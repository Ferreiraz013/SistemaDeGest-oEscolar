<?php

require_once "Pessoa.php";

class Aluno extends Pessoa {
    private $matricula;
    private $curso;
    private $nota1;
    private $nota2;

    public function __construct(
        $nome, $cpf, $email, $telefone,
        $matricula, $curso, $nota1, $nota2
    ) {
        parent::__construct($nome, $cpf, $email, $telefone);
        $this->matricula = $matricula;
        $this->curso = $curso;
        $this->nota1 = $nota1;
        $this->nota2 = $nota2;
    }

    public function getMatricula() {
        return $this->matricula;
    }

    public function getCurso() {
        return $this->curso;
    }

    public function calcularMedia() {
        return ($this->nota1 + $this->nota2) / 2;
    }

    public function verificarSituacao() {
        if ($this->calcularMedia() >= 6) {
            return "Aprovado";
        } else {
            return "Reprovado";
        }
    }
}
?>