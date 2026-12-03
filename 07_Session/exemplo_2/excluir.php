<?php
session_start();
//pega o campo da url
//salva o valor da variavel $id
$id = $_GET['id'];

//remover um item na lista
unset($_SESSION['turma'][$id]);

echo "<h4> Removendo da lista </h4>";
// exibir a lista atualizada
require_once "view_relatorio.php";