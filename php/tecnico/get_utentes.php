<?php
session_start();
require_once '../db_connection.php';

if (isset($_SESSION["id_lar"]) && isset($_GET['medicamento_id'])) {
    $id_lar = $_SESSION["id_lar"];  
    $medicamento_id = $_GET['medicamento_id'];

    $query_utentes = "
        SELECT u.id_utente, u.nome, e.quantidade
        FROM tab_estoque e
        JOIN tab_utente u ON e.id_utente = u.id_utente
        WHERE e.id_medicamento = ? AND u.id_lar = ?
    ";

    $stmt = $conn->prepare($query_utentes);
    $stmt->bind_param("ii", $medicamento_id, $id_lar);  
    $stmt->execute();
    $result_utentes = $stmt->get_result();

    $output = '';
    if ($result_utentes->num_rows > 0) {
        while ($row = $result_utentes->fetch_assoc()) {
            
            $output .= "<tr>";
            $output .= "<td><a href='javascript:void(0)' onclick='setSessionAndRedirect(" . $row['id_utente'] . ")'>" . htmlspecialchars($row['nome']) . "</a></td>";
            $output .= "<td>" . $row['quantidade'] . "</td>";
            $output .= "</tr>";
        }
    } else {
        $output .= "<tr><td colspan='2'>Nenhum utente encontrado para este medicamento.</td></tr>";
    }


    echo $output;
}
?>
