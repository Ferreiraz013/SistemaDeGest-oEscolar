<?php

require_once "Pessoa.php";

class Professor extends Pessoa {
    private $disciplina;
    private $formacao;
    private $salario;

    public function __construct(
        $nome, $cpf, $email, $telefone,
        $disciplina, $formacao, $salario
    ) {
        parent::__construct($nome, $cpf, $email, $telefone);
        $this->disciplina = $disciplina;
        $this->formacao = $formacao;
        $this->salario = $salario;
    }

    public function getDisciplina() {
        return $this->disciplina;
    }

    public function getFormacao() {
        return $this->formacao;
    }

    public function getSalario() {
        return $this->salario;
    }

    public function calcularAumento($percentual) {
        return $this->salario + ($this->salario * $percentual / 100);
    }
}
?>