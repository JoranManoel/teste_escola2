<?php 

// IMPLEMENTAR O CÓDIGO AQUI

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <div class="menu">
        <a href="index.php">Início</a>
        <a href="listar.php">Listar</a>
    </div>
    <h2>Cadastro de Aluno</h2>
    <form action="atualizar.php" method="post">
        <label>Matricula:</label><input type="text" name="matricula" value="<?php echo $aluno['matricula']; ?>"><br>
        <label>Nome:</label><input type="text" name="nome" value="<?php echo $aluno['nome']; ?>"><br>
        <label>Curso:</label><input type="text" name="curso" value="<?php echo $aluno['curso']; ?>"><br>
        <label>Turma:</label><input type="text" name="turma" value="<?php echo $aluno['turma']; ?>"><br>
        <label>Email:</label><input type="email" name="email" value="<?php echo $aluno['email']; ?>"><br><br>
        <button type="submit">Salvar</button>
    </form>
</body>

</html>