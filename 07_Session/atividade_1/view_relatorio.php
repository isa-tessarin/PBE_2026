<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relátorio</title>
</head>
<body>
    <?php if(isset($_SESSION)) : ?>
        <p>Nome:<?= $_SESSION['Usuario'] ?></p>
        <br>
        <p>Plano: <?= $_SESSION['plano'] ?></p>
    <?php else: ?>
        <p>Nenhum usuário guardado na session</p>
    <?php endif; ?>

    <?php if (isset($_SESSION['Playlist'])): ?>
        <p>Total de alunos: <?= count($_SESSION['Playlist']) ?></p> 
        <table border="1">
            <thead>
                <tr>
                    <td>Posição</td>
                    <td>Música</td>
                    <td>Artista</td>
                    <td>Duração</td>
                </tr>
            </thead>
            <tbody>
                <?php foreach($_SESSION['Playlist'] as $id): ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= ['Usuario'] ?></td>
                        <td><?= ['plano'] ?></td>
                        <td></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Playlist vazia</p>
    <?php endif; ?><br>
    <a href="view.php">Rodar o logica.php de novo</a>
</body>
</html>