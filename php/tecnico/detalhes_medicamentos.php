<?php
    require_once '../db_connection.php';

    if (isset($_GET['terapeutica_id'])) {
        $terapeutica_id = intval($_GET['terapeutica_id']);
        
    // Buscar medicamentos associados
    $query_medicamentosAdicionar = "
    SELECT m.id_medicamento, m.nome, e.quantidade AS stock, m.principio_ativo, m.dose, m.marca, t.nome AS tipotoma
    FROM tab_estoque e
    JOIN tab_medicamento m ON e.id_medicamento = m.id_medicamento
    LEFT JOIN tab_tipo_toma t ON m.id_tipo_toma = t.id_tipo_toma
    WHERE e.id_utente = (
        SELECT id_utente 
        FROM tab_terapeutica 
        WHERE id_terapeutica = ?
    )
    AND NOT EXISTS (
        SELECT 1
        FROM tab_medicamento_terapeutica mt
        WHERE mt.id_medicamento = m.id_medicamento 
        AND mt.id_terapeutica = ?
    )";
    $stmt = $conn->prepare($query_medicamentosAdicionar);
    $stmt->bind_param("ii", $terapeutica_id, $terapeutica_id);
    $stmt->execute();
    $result_medicamentosAdicionados = $stmt->get_result();
    $medicamentosAdicionar = $result_medicamentosAdicionados->fetch_all(MYSQLI_ASSOC);
    $stmt->close();


    echo json_encode([
    "medicamentosAdicionar" => $medicamentosAdicionar
    ]);
    exit;
    }
?>
