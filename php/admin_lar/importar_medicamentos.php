<?php
    session_start();
    require_once '../db_connection.php';

    if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
        header("Location: ../login.php");
        exit;
    }

    if (isset($_POST['importar'])) {
        if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0) {
            $fileTmpPath = $_FILES['csv_file']['tmp_name'];
            $fileName = $_FILES['csv_file']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if ($fileExtension != 'csv') {
                echo "<script>alert('Por favor, envie um arquivo CSV.'); window.location.href='importar_medicamentos.php';</script>";
                exit;
            }

            if (($handle = fopen($fileTmpPath, 'r')) !== false) {
                fgetcsv($handle); // Ignora cabeçalho

                $stmt = $conn->prepare("INSERT INTO tab_medicamento (nome, principio_ativo, dose, marca, id_tipo_toma, quantidade_caixa, preco, sos) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                if (!$stmt) {
                    echo "<script>alert('Erro ao preparar a consulta SQL.'); window.location.href='importar_medicamentos.php';</script>";
                    exit;
                }

                while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                    if (count($data) === 1 && strpos($data[0], ';') !== false) {
                        $data = explode(';', $data[0]);
                    }

                    if (count($data) < 7 || count($data) > 8) {
                        echo "<script>alert('Formato de arquivo CSV inválido. Certifique-se de que há 7 ou 8 colunas.'); window.location.href='importar_medicamentos.php';</script>";
                        exit;
                    }

                    $nome_medicamento = trim($data[0]);
                    $principio_ativo = trim($data[1]);
                    $dose = trim($data[2]);
                    $marca = trim($data[3]);
                    $id_tipo_toma = (int)trim($data[4]);
                    $quantidade_caixa = (int)trim($data[5]);
                    $preco = (float)str_replace(',', '.', trim($data[6]));
                    $sos = isset($data[7]) ? (int)trim($data[7]) : 0; // Valor padrão para SOS é 0

                    // Verificação de valores antes da inserção
                    if (empty($marca)) {
                        $marca = null; // Define como NULL se estiver vazio
                    }

                    // Debug: Mostra os valores lidos
                    error_log("DEBUG: Nome: $nome_medicamento, Princípio Ativo: $principio_ativo, Dose: $dose, Marca: $marca, Tipo Toma: $id_tipo_toma, Quantidade Caixa: $quantidade_caixa, Preço: $preco, SOS: $sos");

                    $stmt->bind_param("sssiiidi", $nome_medicamento, $principio_ativo, $dose, $marca, $id_tipo_toma, $quantidade_caixa, $preco, $sos);
                    if (!$stmt->execute()) {
                        echo "<script>alert('Erro ao importar: {$stmt->error}'); window.location.href='importar_medicamentos.php';</script>";
                        exit;
                    }
                }

                fclose($handle);
                echo "<script>alert('Medicamentos importados com sucesso!'); window.location.href='admin_lar.php';</script>";
            } else {
                echo "<script>alert('Erro ao abrir o arquivo CSV.'); window.location.href='importar_medicamentos.php';</script>";
            }
        } else {
            echo "<script>alert('Por favor, envie um arquivo válido.'); window.location.href='importar_medicamentos.php';</script>";
        }
    }
?>
