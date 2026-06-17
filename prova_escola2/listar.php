<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listagem de Alunos</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<div class="container">

    <div class="menu">
        <a href="index.php">Início</a>
        <a href="cadastrar.html">Cadastrar</a>
    </div>

    <div class="card">

        <h2>Alunos Cadastrados</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Matricula</th>
                <th>Nome</th>
                <th>Curso</th>
                <th>Turma</th>
                <th>Email</th>
                <th>Ações</th>
            </tr>

            <?php
            // IMPLEMENTAR O SELECT AQUI

            
            foreach(... as $aluno)
            {
                echo "
                <tr>
                    <td>{$aluno['id_aluno']}</td>
                    <td>{$aluno['matricula']}</td>
                    <td>{$aluno['nome']}</td>
                    <td>{$aluno['curso']}</td>
                    <td>{$aluno['turma']}</td>
                    <td>{$aluno['email']}</td>
                    <td>
                        <a class='btn-editar'
                           href='editar.php?id={$aluno['id_aluno']}'>
                           Editar
                        </a>

                        <a class='btn-excluir'
                           href='excluir.php?id={$aluno['id_aluno']}'>
                           Excluir
                        </a>
                    </td>
                </tr>
                ";
            }

            ?>

        </table>

    </div>

</div>

</body>
</html>