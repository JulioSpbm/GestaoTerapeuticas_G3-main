<?php
$host = "ctesp.dei.isep.ipp.pt";
$username = "2024_DSOS_Grupo3";
$password = "VWwrwe324!";
$database = "2024_DSOS_Grupo3";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Erro na conexão com o banco de dados: " . $conn->connect_error);
}
?>
