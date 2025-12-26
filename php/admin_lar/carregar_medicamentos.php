<?php
session_start();
require_once '../db_connection.php';

$id_utente = $_GET['id_utente'] ?? 0;

$sql = "SELECT tab_medicamento.id_medicamento, tab_medicamento.nome, tab_medicamento.preco, 
        tab_estoque.quantidade 
        FROM tab_estoque 
        INNER JOIN tab_medicamento ON tab_estoque.id_medicamento = tab_medicamento.id_medicamento
        WHERE tab_estoque.id_utente = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_utente);
$stmt->execute();
$result = $stmt->get_result();

$medicamentos = [];
while ($row = $result->fetch_assoc()) {
    $medicamentos[] = $row;
}

echo json_encode($medicamentos);
?>
