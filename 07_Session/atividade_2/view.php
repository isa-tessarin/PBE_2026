<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contatos</title>
</head>
<body>
    <form action="logica.php" method="POST">
    <label for="">Nome:</label><br>
    <input type="text" name="nome">
    <br>
    <label for="">Telefone:</label><br>
    <input type="text" name="telefone">
    <br>
     <label for="categoria">Categoria:</label><br>
            <select id="categoria" name="categoria" required>
                <option value="">selecione...</option>
                <option value="">Familia</option>
                <option value="">Amigos</option>
                <option value="">Trabalho</option>
            </select><br>
    <button type="submit">Salvar</button>
    </form>
</body>
</html>