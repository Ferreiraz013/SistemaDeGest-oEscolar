<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Sistema Escolar</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <div class="container">
        <h1>Sistema de Gestão Escolar</h1>
        <p>Selecione uma opção:</p>
        <div class="menu">
            <a href="cadastro.php?tipo=aluno">Cadastrar Aluno</a>
            <a href="cadastro.php?tipo=professor">Cadastrar Professor</a>
            <a href="cadastro.php?tipo=funcionario">Cadastrar Funcionário</a>
        </div>

        <h2>Consultar cadastros</h2>
        <div class="menu">
            <a href="visualizar.php?tipo=aluno">Visualizar Alunos</a>
            <a href="visualizar.php?tipo=professor">Visualizar Professores</a>
            <a href="visualizar.php?tipo=funcionario">Visualizar Funcionários</a>
        </div>
    </div>
</body>

</html>