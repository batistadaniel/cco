<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "sis_ocorrencia";
$port = 3309;

// Inicia a conexão com o banco de dados usando as variáveis
$mysqli = new mysqli($host, $user, $pass, $dbname, $port);

if ($mysqli->connect_errno) {
    die("Falha na conexão: " . $mysqli->connect_error);
}
