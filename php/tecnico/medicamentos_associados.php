<?php
require_once '../db_connection.php';

if (isset($_GET['terapeutica_id'])) {
    $terapeutica_id = intval($_GET['terapeutica_id']);

    // Buscar dados da terapêutica
    $query_terapeutica = "
        SELECT data_hora_inicio, intervalo_tempo, data_fim, 
        CASE 
            WHEN data_fim IS NULL THEN 'Em curso'
            ELSE IF(data_fim > NOW(), 'Em curso', 'Concluída') 
        END AS observacao
        FROM tab_terapeutica
        WHERE id_terapeutica = ?";
    $stmt = $conn->prepare($query_terapeutica);
    $stmt->bind_param("i", $terapeutica_id);
    $stmt->execute();
    $result_terapeutica = $stmt->get_result();
    $terapeutica = $result_terapeutica->fetch_assoc();
    $stmt->close();

    // Buscar medicamentos associados
    $query_medicamentos = "
                SELECT m.nome, m.principio_ativo, m.dose, m.marca, 
           t.nome AS tipotoma, 
           e.quantidade AS stock
    FROM tab_medicamento_terapeutica mt
    JOIN tab_medicamento m ON mt.id_medicamento = m.id_medicamento
    LEFT JOIN tab_tipo_toma t ON m.id_tipo_toma = t.id_tipo_toma
    LEFT JOIN tab_estoque e ON m.id_medicamento = e.id_medicamento
                                AND e.id_utente = (SELECT id_utente FROM tab_terapeutica WHERE id_terapeutica = ?)
    WHERE mt.id_terapeutica = ?";
    $stmt = $conn->prepare($query_medicamentos);
    $stmt->bind_param("ii", $terapeutica_id, $terapeutica_id);
    $stmt->execute();
    $result_medicamentos = $stmt->get_result();
    $medicamentos = $result_medicamentos->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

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
        "terapeutica" => $terapeutica,
        "medicamentos" => $medicamentos,
        "medicamentosAdicionar" => $medicamentosAdicionar
    ]);
    exit;
}
?>
