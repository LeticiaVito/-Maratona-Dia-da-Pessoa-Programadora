<?php
// conexao.php
$host = "localhost";
$user = "root";
$pass = "Senai@118";//informe a senha super secreta :)
$db   = "banco_paladar"; //ajuste onome para paladar :) 

$conn = new mysqli($host, $user, $pass, $db);

// Verifica se deu erro
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Força charset UTF-8 (importante para acentos)
$conn->set_charset("utf8");
?>