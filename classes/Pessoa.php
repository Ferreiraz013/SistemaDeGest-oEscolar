<?php

class Pessoa {
    private $nome;
    private $cpf;
    private $email;
    private $telefone;

    public function __construct($nome, $cpf, $email, $telefone) {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->email = $email;
        $this->telefone = $telefone;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getCpf() {
        return $this->cpf;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getTelefone() {
        return $this->telefone;
    }
}
?>