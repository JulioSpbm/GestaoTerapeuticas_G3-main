<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Stock</title>
    <link rel="stylesheet" href="../../css/style2.css">
    <link rel="icon" href="../../assets/imgs/favicon.ico" type="image/x-icon">
    <script>
        // Função para exibir a tabela de utentes ao clicar no número de utentes
        function showUtentes(medicamentoId, medicamentoNome) {
            // Ocultar a tabela de medicamentos
            document.getElementById("medicamento-table").style.display = "none";
            
            // Mostrar a tabela de utentes
            document.getElementById("utentes-table").style.display = "block";
            
            // Atualizar o título com o nome do medicamento
            document.getElementById("medicamento-nome").innerHTML = "Utentes com " + medicamentoNome;
            
            // Fazer uma requisição AJAX para buscar os dados dos utentes
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "get_utentes.php?medicamento_id=" + medicamentoId, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    // Substituir o conteúdo da tabela de utentes com os dados retornados
                    document.getElementById("utentes-table-body").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }

        // Função para definir o id_utente na sessão e redirecionar para utente.php
        function setSessionAndRedirect(id_utente) {
            // Enviar o id_utente para a sessão via AJAX
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "set_utente_session.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onload = function() {
                if (xhr.status === 200) {
                    window.location.href = "utente.php";
                }
            };
            xhr.send("id_utente=" + id_utente);
        }
    </script>
</head>
<body class="pag_inicial">
    <header class="header_pag_inic">
        <h1>Rodas & Bengalas SA</h1>
        <?php
        session_start();
        require_once '../db_connection.php';
        
        if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
            $id_lar = $_SESSION["id_lar"];
            $query = "SELECT nome FROM tab_lar WHERE id_lar = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $id_lar);
            $stmt->execute();
            $stmt->bind_result($nome_lar);
            $stmt->fetch();
            echo "<p>" . $nome_lar . "!</p>";
            $stmt->close();
        }
        ?>
    </header>

    <nav class="menuInic">
        <a href="tecnico.php">Início</a>
        <a href="utentes.php">Utentes</a>
        <a class="eu" href="stock.php">Stock</a>
        <a href="../logout.php">Sair</a>
    </nav>

    <div class="container_destaques">
        <?php
  
        $nome_clinica = "Desconhecido";
        if (isset($id_lar)) {
            $query_lar = "SELECT nome FROM tab_lar WHERE id_lar = ?";
            $stmt = $conn->prepare($query_lar);
            $stmt->bind_param("i", $id_lar);
            $stmt->execute();
            $stmt->bind_result($nome_clinica);
            $stmt->fetch();
            $stmt->close();
        }
        ?>
        <h2 id="medicamento-nome">Stock Geral - <?php echo htmlspecialchars($nome_clinica); ?></h2>

        <?php
        $query_medicamentos = "
            SELECT m.id_medicamento, m.nome, m.principio_ativo, m.dose, m.marca, t.nome AS tipo_toma, 
                   SUM(e.quantidade) AS quantidade, COUNT(DISTINCT e.id_utente) AS num_utentes
            FROM tab_medicamento m
            JOIN tab_tipo_toma t ON m.id_tipo_toma = t.id_tipo_toma
            JOIN tab_estoque e ON m.id_medicamento = e.id_medicamento
            JOIN tab_utente u ON e.id_utente = u.id_utente
            WHERE u.id_lar = ?
            GROUP BY m.id_medicamento, m.nome, m.principio_ativo, m.dose, m.marca, t.nome
        ";

        $stmt = $conn->prepare($query_medicamentos);
        $stmt->bind_param("i", $id_lar);
        $stmt->execute();
        $result_medicamentos = $stmt->get_result();

        if ($result_medicamentos->num_rows > 0) {

            echo "<table id='medicamento-table'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>Nome</th>";
            echo "<th>Princípio Ativo</th>";
            echo "<th>Dose</th>";
            echo "<th>Marca</th>";
            echo "<th>Tipo de Toma</th>";
            echo "<th>Quantidade</th>";
            echo "<th>Utentes</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            while ($row = $result_medicamentos->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['nome'] . "</td>";
                echo "<td>" . $row['principio_ativo'] . "</td>";
                echo "<td>" . $row['dose'] . "</td>";
                echo "<td>" . $row['marca'] . "</td>";
                echo "<td>" . $row['tipo_toma'] . "</td>";
                echo "<td>" . $row['quantidade'] . "</td>";
                echo "<td><a href='javascript:void(0)' onclick='showUtentes(" . $row['id_medicamento'] . ", \"" . addslashes($row['nome']) . "\")'>" . $row['num_utentes'] . "</a></td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<p>Não há medicamentos em stock.</p>";
        }
        $stmt->close();
        ?>

        <!-- Tabela de utentes -->
        <div id="utentes-table" style="display:none;">
            <h3 id="medicamento-nome"></h3>
            <table>
                <thead>
                    <tr>
                        <th>Nome do Utente</th>
                        <th>Quantidade</th>
                    </tr>
                </thead>
                <tbody id="utentes-table-body">
                    <!-- Coisas que o negocio do ajax vai preencher -->
                </tbody>
            </table>
        </div>
    </div> 
    
    <footer>
        <p>&copy; 2025 Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>
</body>
</html>
