<?php
session_start();

$_SESSION['Usuario'] = "Isadora";
$_SESSION['plano'] = "Premium";

echo "<pre>";
print_r($_SESSION);
echo "</pre>";


$_SESSION['Playlist'][] = [
    "4 e 15" => "Marília Mendonça",
    "Meteoro da Paixão" => "Luan Santana",
    "Cuida bem dela" => "Henrique e Juliano"
];

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

unset($_SESSION['Playlist'][1]);

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<a href='view_relatorio.php'> Exibir Dados </a>";