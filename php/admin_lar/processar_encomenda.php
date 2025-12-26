<?php
session_start();
require_once '../db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_utente'], $_POST['medicamentos'], $_POST['quantidades'])) {
    $id_lar = $_SESSION['id_lar'];
    $id_utente = intval($_POST['id_utente']); // Garantir que o ID do utente seja inteiro
    $medicamentos = $_POST['medicamentos'];
    $quantidades = $_POST['quantidades'];

    // Validar se a quantidade de medicamentos e quantidades correspondem
    if (count($medicamentos) !== count($quantidades)) {
        die("Erro: Número de medicamentos e quantidades não corresponde.");
    }

    // Definir data da encomenda
    $data_encomenda = date("Y-m-d");

    // Definir estado inicial (id_status = 1 para "Pendente")
    $id_status = 1;

    // Inserir na tabela encomenda, incluindo o id_utente
    $query_encomenda = "INSERT INTO tab_encomenda (data_encomenda, id_lar, id_status, id_utente) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query_encomenda);
    $stmt->bind_param("siii", $data_encomenda, $id_lar, $id_status, $id_utente);
    if (!$stmt->execute()) {
        die("Erro ao inserir encomenda: " . $stmt->error);
    }

    // Obter o id da encomenda recém-criada
    $id_encomenda = $stmt->insert_id;
    $stmt->close();

    // Inserir na tabela detalhe_encomenda
    $query_details = "INSERT INTO tab_detalhe_encomenda (id_encomenda, id_medicamento, quantidade) VALUES (?, ?, ?)";
    $stmt_details = $conn->prepare($query_details);

    foreach ($medicamentos as $index => $id_medicamento) {
        $id_medicamento = intval($id_medicamento);  // Garantir que o valor de id_medicamento seja um número inteiro
        $quantidade = intval($quantidades[$index]);

        // Verificar se o id_medicamento é válido
        if ($id_medicamento <= 0) {
            die("Erro: id_medicamento inválido ou não fornecido.");
        }

        // Bind e execução da query de inserção
        $stmt_details->bind_param("iii", $id_encomenda, $id_medicamento, $quantidade);
        if (!$stmt_details->execute()) {
            die("Erro ao inserir detalhes da encomenda: " . $stmt_details->error);
        }
    }
    $stmt_details->close();

    // Calcular o preço total da fatura
    $total_preco = 0;
    foreach ($medicamentos as $index => $id_medicamento) {
        // Obter o preço unitário do medicamento
        $query_preco = "SELECT preco FROM tab_medicamento WHERE id_medicamento = ?";
        $stmt_preco = $conn->prepare($query_preco);
        $stmt_preco->bind_param("i", $id_medicamento);
        $stmt_preco->execute();
        $stmt_preco->bind_result($preco_unitario);
        if ($stmt_preco->fetch()) {
            $quantidade = intval($quantidades[$index]);
            $total_preco += $preco_unitario * $quantidade;
        }
        $stmt_preco->close();
    }

    // Criar a fatura na tabela `tab_fatura`
    $query_fatura = "INSERT INTO tab_fatura (id_encomenda, id_lar, id_medicamento, id_utente, quantidade, preco_total) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_fatura = $conn->prepare($query_fatura);
    $stmt_fatura->bind_param("iiiiid", $id_encomenda, $id_lar, $id_medicamento, $id_utente, $quantidade, $total_preco);
    if (!$stmt_fatura->execute()) {
        die("Erro ao criar fatura: " . $stmt_fatura->error);
    }

    $stmt_fatura->close();

    // Sucesso na encomenda
    echo "Encomenda realizada com sucesso!";
    header("Location: encomendas.php");
    exit();
}
?>
