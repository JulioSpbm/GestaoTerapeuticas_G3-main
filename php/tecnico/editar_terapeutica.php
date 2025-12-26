<?php
// Iniciar a sessão
session_start();
require_once '../db_connection.php'; 


if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    die("Acesso negado. Faça login para continuar.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_terapeutica = $_POST['id_terapeutica'];
    $intervalo = $_POST['intervalo'] ?? null;
    $data_fim = $_POST['data_fim'] ?? null;


    $data_fim = empty($data_fim) ? null : $data_fim;


    if (!empty($id_terapeutica) && !empty($intervalo)) {

        global $conn;


        $query = "UPDATE tab_terapeutica SET intervalo_tempo = ?, data_fim = ? WHERE id_terapeutica = ?";
        $stmt = $conn->prepare($query);

        if ($stmt === false) {
            die("Erro na preparação da consulta: " . $conn->error);
        }

 
        $stmt->bind_param("isi", $intervalo, $data_fim, $id_terapeutica);


        if ($stmt->execute()) {
            echo "Dados atualizados com sucesso!";
        } else {
            echo "Erro ao atualizar dados: " . $stmt->error;
        }


        $stmt->close();
    } else {
        echo "ID e intervalo são obrigatórios.";
    }
} else {
    echo "Método não permitido.";
}
?>
