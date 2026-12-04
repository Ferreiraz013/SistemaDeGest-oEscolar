<?php
session_start();

$tipo = $_GET['tipo'] ?? '';
$titulos = [
    'aluno' => 'Alunos',
    'professor' => 'Professores',
    'funcionario' => 'Funcionários'
];

if (!isset($titulos[$tipo])) {
    die("Categoria inválida.");
}

$chave = $tipo . 's';
$registros = $_SESSION[$chave] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Visualizar cadastros</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <div class="container">
        <h1>Lista de <?= htmlspecialchars($titulos[$tipo]) ?></h1>

        <?php if (count($registros) == 0) { ?>
            <p>Nenhum cadastro encontrado.</p>
        <?php } else { ?>
            <table>
                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <?php if ($tipo == 'aluno') { ?>
                        <th>Matrícula</th>
                        <th>Curso</th>
                        <th>Média</th>
                        <th>Situação</th>
                    <?php } ?>
                    <?php if ($tipo == 'professor') { ?>
                        <th>Disciplina</th>
                        <th>Formação</th>
                        <th>Salário</th>
                    <?php } ?>
                    <?php if ($tipo == 'funcionario') { ?>
                        <th>Cargo</th>
                        <th>Setor</th>
                        <th>Salário</th>
                    <?php } ?>
                </tr>

                <?php foreach ($registros as $pessoa) { ?>
                    <tr>
                        <td><?= htmlspecialchars($pessoa['nome']) ?></td>
                        <td><?= htmlspecialchars($pessoa['cpf']) ?></td>

                        <?php if ($tipo == 'aluno') { ?>
                            <td><?= htmlspecialchars($pessoa['matricula']) ?></td>
                            <td><?= htmlspecialchars($pessoa['curso']) ?></td>
                            <td><?= number_format((float) $pessoa['media'], 2, ',', '.') ?></td>
                            <td><?= htmlspecialchars($pessoa['situacao']) ?></td>
                        <?php } ?>

                        <?php if ($tipo == 'professor') { ?>
                            <td><?= htmlspecialchars($pessoa['disciplina']) ?></td>
                            <td><?= htmlspecialchars($pessoa['formacao']) ?></td>
                            <td>R$ <?= number_format((float) $pessoa['salario'], 2, ',', '.') ?></td>
                        <?php } ?>

                        <?php if ($tipo == 'funcionario') { ?>
                            <td><?= htmlspecialchars($pessoa['cargo']) ?></td>
                            <td><?= htmlspecialchars($pessoa['setor']) ?></td>
                            <td>R$ <?= number_format((float) $pessoa['salario'], 2, ',', '.') ?></td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>

        <br>
        <a href="index.php">Voltar ao início</a>
    </div>
</body>

</html>