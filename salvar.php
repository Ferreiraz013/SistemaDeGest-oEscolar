<?php
session_start();

require_once "classes/Pessoa.php";
require_once "classes/Aluno.php";
require_once "classes/Professor.php";
require_once "classes/Funcionario.php";

$tipo = $_POST['tipo'] ?? '';
if (!in_array($tipo, ['aluno', 'professor', 'funcionario'], true)) {
    die("Tipo inválido.");
}

$nome = trim($_POST['nome'] ?? '');
$cpf = trim($_POST['cpf'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');

if (
    $nome === '' ||
    $cpf === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $telefone === ''
) {
    die("Preencha corretamente os dados pessoais.");
}

if ($tipo === 'aluno') {
    $matricula = trim($_POST['matricula'] ?? '');
    $curso = trim($_POST['curso'] ?? '');
    $nota1 = filter_var($_POST['nota1'] ?? null, FILTER_VALIDATE_FLOAT);
    $nota2 = filter_var($_POST['nota2'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($matricula === '' || $curso === '') {
        die("Preencha matrícula e curso.");
    }

    if (
        $nota1 === false || $nota2 === false ||
        $nota1 < 0 || $nota1 > 10 ||
        $nota2 < 0 || $nota2 > 10
    ) {
        die("Notas inválidas.");
    }

    $objeto = new Aluno(
        $nome,
        $cpf,
        $email,
        $telefone,
        $matricula,
        $curso,
        $nota1,
        $nota2
    );

    $registro = [
        'nome' => $objeto->getNome(),
        'cpf' => $objeto->getCpf(),
        'email' => $objeto->getEmail(),
        'matricula' => $objeto->getMatricula(),
        'curso' => $objeto->getCurso(),
        'media' => $objeto->calcularMedia(),
        'situacao' => $objeto->verificarSituacao()
    ];
} elseif ($tipo === 'professor') {
    $disciplina = trim($_POST['disciplina'] ?? '');
    $formacao = trim($_POST['formacao'] ?? '');
    $salario = filter_var($_POST['salario'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($disciplina === '' || $formacao === '') {
        die("Preencha disciplina e formação.");
    }

    if ($salario === false || $salario < 0) {
        die("Salário inválido.");
    }

    $objeto = new Professor(
        $nome,
        $cpf,
        $email,
        $telefone,
        $disciplina,
        $formacao,
        $salario
    );

    $registro = [
        'nome' => $objeto->getNome(),
        'cpf' => $objeto->getCpf(),
        'email' => $objeto->getEmail(),
        'disciplina' => $objeto->getDisciplina(),
        'formacao' => $objeto->getFormacao(),
        'salario' => $objeto->getSalario()
    ];
} else {
    $cargo = trim($_POST['cargo'] ?? '');
    $setor = trim($_POST['setor'] ?? '');
    $salario = filter_var($_POST['salario'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($cargo === '' || $setor === '') {
        die("Preencha cargo e setor.");
    }

    if ($salario === false || $salario < 0) {
        die("Salário inválido.");
    }

    $objeto = new Funcionario(
        $nome,
        $cpf,
        $email,
        $telefone,
        $cargo,
        $setor,
        $salario
    );

    $registro = [
        'nome' => $objeto->getNome(),
        'cpf' => $objeto->getCpf(),
        'email' => $objeto->getEmail(),
        'cargo' => $objeto->getCargo(),
        'setor' => $objeto->getSetor(),
        'salario' => $objeto->getSalario()
    ];
}

if (!isset($_SESSION[$tipo . 's'])) {
    $_SESSION[$tipo . 's'] = [];
}

$_SESSION[$tipo . 's'][] = $registro;

header("Location: visualizar.php?tipo=" . urlencode($tipo));
exit;
