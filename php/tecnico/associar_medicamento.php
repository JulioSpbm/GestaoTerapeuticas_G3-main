<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['id_terapeutica'], $data['id_medicamento'])) {
        $id_terapeutica = $data['id_terapeutica'];
        $id_medicamento = $data['id_medicamento'];


        session_start();
        require_once '../db_connection.php'; 

    
        $sql = "INSERT INTO tab_medicamento_terapeutica (id_terapeutica, id_medicamento) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);

        // Verificar se a preparação da query falhou
        if ($stmt === false) {
            echo json_encode(["success" => false, "error" => "Erro na preparação da query"]);
            exit;
        }

        $stmt->bind_param("ii", $id_terapeutica, $id_medicamento);

        if ($stmt->execute()) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "error" => "Erro ao executar a query"]);
        }

        $stmt->close();
        $conn->close();
    } else {
        echo json_encode(["success" => false, "error" => "Dados inválidos"]);
    }
}
?>
