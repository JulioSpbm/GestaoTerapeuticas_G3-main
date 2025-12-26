<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial Técnico</title>
    <link rel="stylesheet" href="../../css/style2.css">
    <link rel="icon" href="../../assets/imgs/favicon.ico" type="image/x-icon">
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
            echo "<p>" . htmlspecialchars($nome_lar) . "!</p>";
            $stmt->close();
        }
        ?>
    </header>

    <nav class="menuInic">
        <a class="eu" href="tecnico.php">Início</a>
        <a href="utentes.php">Utentes</a>
        <a href="stock.php">Stock</a>
        <a href="../logout.php">Sair</a>
    </nav>

    <div class="container_destaques">
        <?php
        if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
            $id_lar = $_SESSION["id_lar"];
            $query_utentes = "SELECT 
                                u.id_utente, 
                                u.nome, 
                                u.foto, 
                                t.id_terapeutica,
                                t.data_hora_inicio, 
                                t.intervalo_tempo, 
                                t.data_fim,
                                COUNT(mt.id_medicamento) AS numero_medicamentos
                              FROM 
                                tab_utente u
                              JOIN 
                                tab_terapeutica t ON u.id_utente = t.id_utente
                              LEFT JOIN 
                                tab_medicamento_terapeutica mt ON t.id_terapeutica = mt.id_terapeutica
                              WHERE 
                                u.id_lar = ?
                              GROUP BY 
                                u.id_utente, 
                                u.nome, 
                                u.foto, 
                                t.id_terapeutica, 
                                t.data_hora_inicio, 
                                t.intervalo_tempo, 
                                t.data_fim;";
            $stmt_utentes = $conn->prepare($query_utentes);
            $stmt_utentes->bind_param("i", $id_lar);
            $stmt_utentes->execute();
            $stmt_utentes->bind_result($id_utente, $nome, $foto, $id_terapeutica, $data_hora_inicio, $intervalo_tempo, $data_fim, $numero_medicamentos);

            $utentes_data = [];
            while ($stmt_utentes->fetch()) {
                $utentes_data[$id_utente]['nome'] = $nome;
                $utentes_data[$id_utente]['foto'] = $foto;
                $utentes_data[$id_utente]['terapeuticas'][] = [
                    'id_terapeutica' => $id_terapeutica,
                    'data_hora_inicio' => $data_hora_inicio,
                    'intervalo_tempo' => $intervalo_tempo,
                    'data_fim' => $data_fim,
                    'numero_medicamentos' => $numero_medicamentos
                ];
            }
            $stmt_utentes->close();

            foreach ($utentes_data as $id_utente => $utente) {
                echo "<h2>Terapeuticas do utente: " . htmlspecialchars($utente['nome']) . "</h2>";
                echo '<div class="div-terapeutica">
                        <img src="data:image/jpeg;base64,' . base64_encode($utente['foto']) . '" alt="Foto do Utente: ' . htmlspecialchars($utente['nome']) . '">
                        <table class="tabela_utente">
                            <tr>
                                <th>Início</th>
                                <th>Intervalo (Horas)</th>
                                <th>Fim</th>
                                <th>Medicamentos</th>
                                <th>Próximo horário</th>
                                <th>Tomar Terapêutica</th>
                            </tr>';
                foreach ($utente['terapeuticas'] as $terapeutica) {
                    $data_fim = empty($terapeutica['data_fim']) ? 'Indeterminado' : htmlspecialchars($terapeutica['data_fim']);
                    $intervalo_tempo = htmlspecialchars($terapeutica['intervalo_tempo']) . 'H';

                    echo '<tr>
                            <td>' . htmlspecialchars($terapeutica['data_hora_inicio']) . '</td>
                            <td>' . $intervalo_tempo . '</td>
                            <td>' . $data_fim . '</td>
                            <td>
                                <a href="detalhes_medicamentos.php?id_terapeutica=' . htmlspecialchars($terapeutica['id_terapeutica']) . '">'
                                . htmlspecialchars($terapeutica['numero_medicamentos']) . '
                                </a>
                            </td>
                            <td>teste</td>
                            <td class="actions"><button>Tomar terapêutica</button></td>
                        </tr>';
                }
                echo '  </table>
                    </div>
                    <br><br>';
            }
        }
        ?>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const medicamentosTabela = document.querySelector("#medicamentos-terapeutica tbody");

            document.querySelectorAll("a[href^='detalhes_medicamentos.php']").forEach(link => {
                link.addEventListener("click", function (event) {
                    event.preventDefault();

                    const terapeuticaId = new URL(this.href).searchParams.get("id_terapeutica");

                    fetch(`detalhes_medicamentos.php?id_terapeutica=${terapeuticaId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                alert("Erro: " + data.error);
                                return;
                            }

                            medicamentosTabela.innerHTML = "";
                            if (data.medicamentos.length === 0) {
                                medicamentosTabela.innerHTML = "<tr><td colspan='6'>Nenhum medicamento associado à terapêutica.</td></tr>";
                            } else {
                                data.medicamentos.forEach(med => {
                                    medicamentosTabela.innerHTML += `
                                        <tr>
                                            <td>${med.nome}</td>
                                            <td>${med.principio_ativo}</td>
                                            <td>${med.dose}</td>
                                            <td>${med.marca}</td>
                                            <td>${med.tipotoma}</td>
                                            <td>${med.stock}</td>
                                        </tr>`;
                                });
                            }
                        })
                        .catch(error => {
                            console.error("Erro ao buscar detalhes:", error);
                            alert("Ocorreu um erro ao carregar os dados.");
                        });
                });
            });
        });
    </script>

    <footer>
        <p>&copy; 2025 Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>
</body>
</html>