<?php

require_once '../db_connection.php'; 

// Verifica se os dados foram enviados via POST
if (isset($_POST['id_terapeutica']) && isset($_POST['data_fim'])) {
    $id_terapeutica = $_POST['id_terapeutica'];
    $data_fim = $_POST['data_fim'];

    
    $query = "UPDATE tab_terapeutica SET data_fim = ? WHERE id_terapeutica = ?";
    $stmt = $conn->prepare($query);

    
    if ($stmt === false) {
        echo "Erro ao preparar a consulta: " . $conn->error;
        exit;
    }

    $stmt->bind_param("ss", $data_fim, $id_terapeutica);

    $stmt->execute();

    
    if ($stmt->affected_rows > 0) {
        echo "Terapêutica finalizada com sucesso!";
    } else {
        echo "Erro ao finalizar a terapêutica ou nenhum dado foi alterado.";
    }

    $stmt->close();
} else {
    echo "Dados não recebidos.";
}
?>
