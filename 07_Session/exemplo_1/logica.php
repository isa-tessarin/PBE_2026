<?php
session_start();

$_SESSION['nome'] = "Ana";
$_SESSION['curso'] = "Desenvolvimento de Sistemas";

echo "<h4> primeiro PRINT </h4>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// criar uma lista e adicionando os valores
// igual o append no python
$_SESSION['turma'][] = [
    "nome" => "Maria",
    "curso" => "ADS"
];

$_SESSION['turma'][] = [
    "nome" => "José",
    "curso" => "TI"
];

echo "<h4> segundo PRINT </h4>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<a href='deletar.php'> Apagar </a> <br>";
echo "<a href='view_relatorio.php'> Exibir Dados </a>";