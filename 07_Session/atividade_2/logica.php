<?php
session_start();

$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$categoria = $_POST['categoria'];

$SESSION['ultimo'] = $nome;

$SESSION['contatos'][]=[
    'nome' => "$nome";
    'telefone' => "$telefone";
    'categoria' => "$categoria";
];

require_once "view_relatorio.php";