<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios de alunos</title>
</head>
<body>
    <h1>Relatório de alunos</h1>
    <?php if (isset($_SESSION['nome'])): ?>
        <p>Nome: <?= $_SESSION['nome'] ?></p>
        <p>Curso: <?= $_SESSION['curso'] ?? 'Não informado' ?></p>
    <?php else: ?>
        <p>Nenhum nome encontrado</p>
    <?php endif; ?>

    <h2>Turma</h2>
    <?php if (isset($_SESSION['turma'])): ?>
        <p>Total de alunos: <?= count($_SESSION['turma']) ?></p> 
        <table border="1">
            <thead>
                <tr>
                    <td>Posição</td>
                    <td>Nome</td>
                    <td>Curso</td>
                    <td>Excluir</td>
                </tr>
            </thead>
            <tbody>
                <?php foreach($_SESSION['turma'] as $id => $aluno): ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $aluno['nome'] ?></td>
                        <td><?= $aluno['curso'] ?></td>
                        <td><a href="excluir.php?id=<?= $id ?>"> Excluir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nenhum aluno encontrado</p>
    <?php endif; ?><br>
    <a href="view.php">Voltar ao Início</a>
</body>
</html>