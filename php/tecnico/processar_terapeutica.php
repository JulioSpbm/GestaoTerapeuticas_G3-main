<?php

session_start();


require_once '../db_connection.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if (isset($_SESSION['id_utente'])) {
        $id_utente = $_SESSION['id_utente'];

        // Obter os dados do formulário
        $data_inicio = $_POST['dataInicio'];
        $intervalo = $_POST['intervalo'];
        $data_fim = !empty($_POST['dataFim']) ? $_POST['dataFim'] : null;


        $query = "INSERT INTO tab_terapeutica (id_utente, data_hora_inicio, intervalo_tempo, data_fim) VALUES (?, ?, ?, ?)";

       
        $conn->begin_transaction();

        try {
            
            $stmt = $conn->prepare($query);
            $stmt->bind_param("isss", $id_utente, $data_inicio, $intervalo, $data_fim);

            
            $stmt->execute();

            
            $conn->commit();

           
            $stmt->close();

            
            header("Location: utente.php");
            exit;

        } catch (Exception $e) {
           
            $conn->rollback();
            echo "Erro: " . $e->getMessage();
        }
    } else {
        echo "Erro: Usuário não autenticado.";
    }
}
?>
