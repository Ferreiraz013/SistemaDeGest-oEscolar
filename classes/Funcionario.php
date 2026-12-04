<?php

require_once "Pessoa.php";

class Funcionario extends Pessoa {
    private $cargo;
    private $setor;
    private $salario;

    public function __construct(
        $nome, $cpf, $email, $telefone,
        $cargo, $setor, $salario
    ) {
        parent::__construct($nome, $cpf, $email, $telefone);
        $this->cargo = $cargo;
        $this->setor = $setor;
        $this->salario = $salario;
    }

    public function getCargo() {
        return $this->cargo;
    }

    public function getSetor() {
        return $this->setor;
    }

    public function getSalario() {
        return $this->salario;
    }

    public function calcularSalarioAnual() {
        return $this->salario * 12;
    }
}
?>