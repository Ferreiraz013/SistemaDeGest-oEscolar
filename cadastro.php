<?php
$tipo = $_GET['tipo'] ?? '';
$tipos = ['aluno', 'professor', 'funcionario'];

if (!in_array($tipo, $tipos, true)) {
    die("Tipo de cadastro inválido.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <div class="container">
        <h1>Cadastro de <?= htmlspecialchars(ucfirst($tipo)) ?></h1>

        <form action="salvar.php" method="POST">
            <input type="hidden" name="tipo" value="<?= htmlspecialchars($tipo) ?>">

            <label>Nome:</label>
            <input type="text" name="nome" required>

            <label>CPF:</label>
            <input type="text" name="cpf" required>

            <label>E-mail:</label>
            <input type="email" name="email" required>

            <label>Telefone:</label>
            <input type="text" name="telefone" required>

            <?php if ($tipo == 'aluno') { ?>
                <label>Matrícula:</label>
                <input type="text" name="matricula" required>

                <label>Curso:</label>
                <input type="text" name="curso" required>

                <label>Nota 1:</label>
                <input type="number" name="nota1" min="0" max="10" step="0.1" required>

                <label>Nota 2:</label>
                <input type="number" name="nota2" min="0" max="10" step="0.1" required>
            <?php } ?>

            <?php if ($tipo == 'professor') { ?>
                <label>Disciplina:</label>
                <input type="text" name="disciplina" required>

                <label>Formação:</label>
                <input type="text" name="formacao" required>

                <label>Salário:</label>
                <input type="number" name="salario" min="0" step="0.01" required>
            <?php } ?>

            <?php if ($tipo == 'funcionario') { ?>
                <label>Cargo:</label>
                <input type="text" name="cargo" required>

                <label>Setor:</label>
                <input type="text" name="setor" required>

                <label>Salário:</label>
                <input type="number" name="salario" min="0" step="0.01" required>
            <?php } ?>

            <button type="submit">Cadastrar</button>
        </form>

        <a href="index.php">Voltar ao início</a>
    </div>
</body>

</html>