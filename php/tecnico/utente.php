<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página do Utente</title>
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
            echo "<p>" . $nome_lar . "!</p>";
            $stmt->close();
        }
        ?>
    </header>

    <nav class="menuInic">
        <a href="tecnico.php">Início</a>
        <a class="eu" href="utentes.php">Utentes</a>
        <a href="stock.php">Stock</a>
        <a href="../logout.php">Sair</a>
    </nav>

    <div class="utente-container">
        <?php
        if (isset($_SESSION['id_utente'])) {
            $id_utente = $_SESSION['id_utente'];

            $query = "SELECT nome, data_nascimento, genero, foto FROM tab_utente WHERE id_utente = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $id_utente);
            $stmt->execute();
            $stmt->bind_result($nome, $data_nascimento, $genero, $foto);
            
            if ($stmt->fetch()) {
                $dataAtual = new DateTime();
                $dataNascimento = new DateTime($data_nascimento);
                $idade = $dataAtual->diff($dataNascimento)->y;

                echo "<div class='utente-details'>";
                echo "<h2>" . htmlspecialchars($nome) . "</h2>";
                echo "<p><span>Idade:</span> " . htmlspecialchars($idade) . " anos</p>";
                echo $genero == 0 ? "<p><span>Gênero:</span> Mulher</p>" : "<p><span>Gênero:</span> Homem</p>";
                echo "</div>";

                echo '<img src="data:image/jpeg;base64,' . base64_encode($foto) . '" alt="Foto do Utente: ' . htmlspecialchars($nome) . '">';
            } else {
                echo "<p>Utente não encontrado.</p>";
            }
            
            $stmt->close();
        } else {
            echo "<p>Nenhum utente selecionado.</p>";
        }
        ?>
    </div>


    <div class="container_destaques">
        <?php
        if (isset($_SESSION['id_utente'])) {
            $query_medicamentos = "
                SELECT m.nome AS medicamento, e.quantidade, m.principio_ativo, m.dose, m.marca, t.nome AS tipo_toma
                FROM tab_estoque e
                JOIN tab_medicamento m ON e.id_medicamento = m.id_medicamento
                LEFT JOIN tab_tipo_toma t ON m.id_tipo_toma = t.id_tipo_toma
                WHERE e.id_utente = ?";
            $stmt = $conn->prepare($query_medicamentos);
            $stmt->bind_param("i", $id_utente);
            $stmt->execute();
            $result_medicamentos = $stmt->get_result();

            if ($result_medicamentos->num_rows > 0) {
                echo "<h2>Medicamentos que " . $nome . " tem</h2>";
                echo "<table>";
                echo "<thead><tr><th>Nome do Medicamento</th><th>Princípio Ativo</th><th>Dose</th><th>Marca</th><th>Tipo de Toma</th><th>Quantidade</th></tr></thead>";
                echo "<tbody>";
                while ($row = $result_medicamentos->fetch_assoc()) {
                    echo "<tr><td>" . $row['medicamento'] . "</td><td>" . $row['principio_ativo'] . "</td><td>" . $row['dose'] . "</td><td>" . $row['marca'] . "</td><td>" . $row['tipo_toma'] . "</td><td>" . $row['quantidade'] . "</td></tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<p>Este utente não tem medicamentos associados.</p>";
            }
            $stmt->close();
        }
        ?>
        <br><br>

        <!-- Seção de Terapêuticas -->
        <div class="container_destaques">
            <?php
            if (isset($_SESSION['id_utente'])) {
                $query_terapeuticas = "
                    SELECT 
                        t.id_terapeutica,
                        t.data_hora_inicio, 
                        t.intervalo_tempo, 
                        t.data_fim,
                        COUNT(mt.id_medicamento) AS numero_medicamentos
                    FROM tab_terapeutica t
                    LEFT JOIN tab_medicamento_terapeutica mt ON t.id_terapeutica = mt.id_terapeutica
                    WHERE t.id_utente = ?
                    GROUP BY t.id_terapeutica, t.data_hora_inicio, t.intervalo_tempo, t.data_fim";
                $stmt = $conn->prepare($query_terapeuticas);
                $stmt->bind_param("i", $id_utente);
                $stmt->execute();
                $result_terapeuticas = $stmt->get_result();

                if ($result_terapeuticas->num_rows > 0) {
                    echo "<h2>Terapêuticas de " . $nome . "</h2>";
                    echo "<table>";
                    echo "<thead><tr><th>Início</th><th>Intervalo (horas)</th><th>Fim</th><th>Observação</th><th>Medicamentos</th><th>Editar</th></tr></thead>";
                    echo "<tbody>";
                    while ($row = $result_terapeuticas->fetch_assoc()) {
                        $observacao = is_null($row['data_fim']) ? "Em curso" : (new DateTime($row['data_fim']) > $dataAtual ? "Em curso" : "Concluída");

                        echo "<tr>";
                        echo "<td>" . $row['data_hora_inicio'] . "</td>";
                        echo "<td>" . $row['intervalo_tempo'] . "H</td>";
                        echo "<td>" . ($row['data_fim'] ?? "Indefinido") . "</td>";
                        echo "<td>" . $observacao . "</td>";

                        echo "<td><a href='medicamentos_associados.php?terapeutica_id=" . $row['id_terapeutica'] . "'>" . $row['numero_medicamentos'] . "</a></td>";

                        echo "<td><a href='#' class='editar-btn' data-id='" . $row['id_terapeutica'] . "' 
                        data-inicio='" . $row['data_hora_inicio'] . "' 
                        data-intervalo='" . $row['intervalo_tempo'] . "' 
                        data-fim='" . $row['data_fim'] . "'>Editar</a></td>";
                        echo "</tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<p>Este utente não tem terapêuticas associadas.</p>";
                }
                $stmt->close();
            }
            ?>
            <br><br>
            <button id="btnCriarTerapetutica">Criar Terapêutica</button>
        </div>
    </div>

    <div class="container_destaques">
        <div id="detalhes-terapeutica" style="display: none;">
            <h2>Detalhes da Terapêutica</h2>
            <table id="terapeutica-info-tabela">
                <thead>
                    <tr>
                        <th>Início</th>
                        <th>Intervalo (horas)</th>
                        <th>Fim</th>
                        <th>Observação</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <br><br>
            <h3>Medicamentos Associados</h3>
            <table id="medicamentos-terapeutica">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Princípio Ativo</th>
                        <th>Dose</th>
                        <th>Marca</th>
                        <th>Tipo de Toma</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <br><br>
            <h3>Medicamentos Não Associados</h3>
            <table id="medicamentos-nao-associados">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Princípio Ativo</th>
                        <th>Dose</th>
                        <th>Marca</th>
                        <th>Tipo de Toma</th>
                        <th>Stock</th>
                        <th>Associar</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <br><br>
            <button id="voltar-btn">Voltar</button>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
        const detalhesDiv = document.getElementById("detalhes-terapeutica");
        const terapeuticaTabela = document.getElementById("terapeutica-info-tabela").querySelector("tbody");
        const medicamentosTabela = document.getElementById("medicamentos-terapeutica").querySelector("tbody");
        const medicamentosAdicionarTabela = document.getElementById("medicamentos-nao-associados").querySelector("tbody");
        const voltarBtn = document.getElementById("voltar-btn");

        let terapeuticaId = null;

        // clique nos links dos medicamentos
        document.querySelectorAll("a[href^='medicamentos_associados.php']").forEach(link => {
            link.addEventListener("click", function (event) {
                event.preventDefault();
                
                // Obter o ID da terapêutica do link
                terapeuticaId = new URL(this.href).searchParams.get("terapeutica_id");

                // Fazer uma requisição AJAX para buscar os dados
                fetch(`medicamentos_associados.php?terapeutica_id=${terapeuticaId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) {
                            alert("Erro: " + data.error); 
                            return;
                        }

                        // Esconder as tabelas principais
                        document.querySelector(".container_destaques").style.display = "none";

                        terapeuticaTabela.innerHTML = `
                            <tr>
                                <td>${data.terapeutica.data_hora_inicio}</td>
                                <td>${data.terapeutica.intervalo_tempo}H</td>
                                <td>${data.terapeutica.data_fim || "Indefinido"}</td>
                                <td>${data.terapeutica.observacao}</td>
                            </tr>
                        `;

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
                                    </tr>
                                `;
                            });
                        }

                        medicamentosAdicionarTabela.innerHTML = "";
                        if (data.medicamentosAdicionar.length === 0) {
                            medicamentosAdicionarTabela.innerHTML = "<tr><td colspan='7'>Nenhum medicamento disponível para adicionar.</td></tr>";
                        } else {
                            data.medicamentosAdicionar.forEach(med => {
                                medicamentosAdicionarTabela.innerHTML += `
                                    <tr>
                                        <td>${med.nome}</td>
                                        <td>${med.principio_ativo}</td>
                                        <td>${med.dose}</td>
                                        <td>${med.marca}</td>
                                        <td>${med.tipotoma}</td>
                                        <td>${med.stock}</td>
                                        <td><button class="adicionar-btn" data-id-medicamento="${med.id_medicamento}">Associar</button></td>
                                    </tr>
                                `;
                            });
                        }

                        // Mostrar a seção de detalhes
                        detalhesDiv.style.display = "block";
                    })
                    .catch(error => {
                        console.error("Erro ao buscar detalhes:", error);
                        alert("Ocorreu um erro ao carregar os dados.");
                    });
            });
        });

        // Botão de voltar
        voltarBtn.addEventListener("click", function () {
            detalhesDiv.style.display = "none";
            document.querySelector(".container_destaques").style.display = "block";
        });

        document.addEventListener("click", function (event) {
            if (event.target && event.target.classList.contains("adicionar-btn")) {
                const idMedicamento = event.target.getAttribute("data-id-medicamento");

                // Criar o objeto com os dados a serem enviados
                const dadosParaEnviar = {
                    id_terapeutica: terapeuticaId,
                    id_medicamento: idMedicamento
                };

                console.log("Dados que serão enviados:", dadosParaEnviar);

                // Fazer requisição para associar medicamento à terapêutica
                fetch("associar_medicamento.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(dadosParaEnviar)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Medicamento associado com sucesso!");
                        location.reload();
                    } else {
                        alert("Erro ao associar medicamento.");
                    }
                })
                .catch(error => {
                    console.error("Erro ao associar medicamento:", error);
                    alert("Ocorreu um erro ao associar o medicamento.");
                });
            }
        });
    });
    </script>


    <footer>
        <p>&copy; 2025 Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>

    <!-- Modal para o formulário de editar -->
    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>Editar Terapêutica</h3>
            <form id="editarForm">
                <div class="form-group">
                    <label for="inicio">Data de Início:</label>
                    <input type="datetime-local" id="inicio" name="inicio" readonly>
                </div>
                <div class="form-group">
                    <label for="intervalo">Intervalo (horas):</label>
                    <input type="number" id="intervalo" name="intervalo" min="1" required>
                </div>
                <div class="form-group">
                    <label for="fim">Data de Fim:</label>
                    <input type="date" id="fim" name="fim">
                </div>
                <div class="form-actions">
                    <button type="submit" id="enviarEditarBtn">Enviar</button>
                    <button type="button" id="finalizarBtn">Finalizar Terapêutica</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Formulário para adicionar uma nova terapêutica -->
    <div id="modalCriar" class="modal">
        <div class="modal-content">
            <span class="close" id="closeCriarTerapêutica">&times;</span>
            <h3>Criar Terapêutica</h3>
            <form id="formCriarTerapêutica" action="processar_terapeutica.php" method="POST">
                <div class="form-group">
                    <label for="dataInicio">Data de Início:</label>
                    <input 
                        type="datetime-local" 
                        id="dataInicio" 
                        name="dataInicio" 
                        required 
                        readonly>
                </div>
                <div class="form-group">
                    <label for="intervalo">Intervalo (horas):</label>
                    <input 
                        type="number" 
                        id="intervaloCriar" 
                        name="intervalo" 
                        min="1" 
                        required>
                </div>
                <div class="form-group">
                    <label for="dataFim">Data de Fim:</label>
                    <input 
                        type="date" 
                        id="dataFim" 
                        name="dataFim">
                </div>
                <div class="form-actions">
                    <button type="submit" id="criarTerapêuticaBtn">Criar Terapêutica</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Função para preencher o campo dataInicio com a data e hora atual
        function preencherDataInicio() {
            const dataInicioField = document.getElementById('dataInicio');
            const now = new Date();

            // Formatar data para 'YYYY-MM-DDTHH:mm' (formato de datetime-local)
            const formattedDate = now.toISOString().slice(0, 16);

            // Definir valor do campo
            dataInicioField.value = formattedDate;

            // Atualizar a data mínima do campo dataFim
            atualizarDataFimMin(formattedDate);
        }

        // Função para atualizar o atributo min do campo dataFim
        function atualizarDataFimMin(dataMinima) {
            const dataFimField = document.getElementById('dataFim');
            dataFimField.min = dataMinima.split("T")[0]; // Define apenas a parte de data (YYYY-MM-DD)
        }

        // Script para abrir e fechar o modal de criação de terapêutica
        const modalCriar = document.getElementById('modalCriar');
        const btnCriar = document.getElementById('btnCriarTerapetutica'); 
        const btnFecharCriar = document.getElementById('closeCriarTerapêutica'); 

        // Abrir o modal de criação e preencher a data de início ao clicar no botão "Criar Terapêutica"
        btnCriar.addEventListener('click', function() {
            preencherDataInicio(); 
            modalCriar.style.display = "block"; 
            disableScroll(); 
        });

        // Fechar o modal de criação quando o botão "X" for clicado
        btnFecharCriar.addEventListener('click', function() {
            modalCriar.style.display = "none";
            enableScroll(); 
        });

        function disableScroll() {
            document.body.style.overflow = "hidden";
        }

        function enableScroll() {
            document.body.style.overflow = "auto";
        }

        


        //Script para editar
        // Adicionando controle de rolagem no modal
        var modal = document.getElementById('modalEditar');
        var btnEditar = document.querySelectorAll('.editar-btn'); // Todos os botões "Editar"
        var btnFechar = document.getElementsByClassName("close")[0];
        var btnCancelar = document.getElementById("cancelarBtn");
        var form = document.getElementById('formEditar'); // Referência ao formulário
        
        // Abrir o modal quando o botão "Editar" for clicado
        btnEditar.forEach(function(btn) {
            btn.addEventListener('click', function(event) {
                event.preventDefault(); 
                
                // pega o id da terapêutica do botão clicado
                var id_terapeutica = event.target.getAttribute('data-id');
                
                // pega os dados da linha que foi clicada
                var linha = event.target.closest('tr');
                var intervalo = linha.cells[1].textContent;
                var fim = linha.cells[2].textContent;

                // preenche o formulário com os dados da linha
                document.getElementById('inicio').value = linha.cells[0].textContent; // A data/hora de início
                document.getElementById('intervalo').value = intervalo;
                document.getElementById('fim').value = fim;

                
                document.getElementById('modalEditar').setAttribute('data-id', id_terapeutica);

                modal.style.display = "block";

                
                disableScroll();
            });
        });

        btnFechar.addEventListener('click', function() {
            modal.style.display = "none";
            enableScroll(); 
        });

        // script para o botão "Finalizar Terapêutica"
        document.getElementById("finalizarBtn").addEventListener('click', function() {
        // pega o ID da terapêutica a partir do atributo data-id no modal
        var id_terapeutica = document.getElementById('modalEditar').getAttribute('data-id');
        
        // pega a data atual para finalizar a terapêutica
        var data_fim = new Date().toISOString().slice(0, 10); // Obtém a data no formato YYYY-MM-DD

        console.log("Finalizando terapêutica: ID=" + id_terapeutica + ", Data de Fim=" + data_fim);

        // faz a requisição para atualizar a data_fim
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "finalizar_terapeutica.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        // envia a requisição com os dados
        xhr.send("id_terapeutica=" + id_terapeutica + "&data_fim=" + data_fim);

        // fechar o modal depois da a finalização
        xhr.onload = function() {
            if (xhr.status == 200) {
                console.log(xhr.responseText);
                
                location.reload();  // recarrega a página
            } else {
                alert("Erro ao finalizar a terapêutica.");
            }
        };
    });

        document.getElementById("enviarEditarBtn").addEventListener("click", function(event) {
        event.preventDefault(); // Previne o envio padrão do formulário

        // pega o id da terapêutica a partir do atributo data-id no modal
        var id_terapeutica = document.getElementById('modalEditar').getAttribute('data-id');

        // obtém os valores editados do formulário
        var intervalo = document.getElementById("intervalo").value;
        var data_fim = document.getElementById("fim").value;

        if (!intervalo || intervalo <= 0) {
            alert("O campo 'Intervalo' é obrigatório e deve ser maior que zero.");
            return;
        }

        console.log("Atualizando terapêutica: ID=" + id_terapeutica + ", Intervalo=" + intervalo + ", Data de Fim=" + data_fim);

        //requisição para atualizar os dados no servidor
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "editar_terapeutica.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        // enviar a requisição com os dados
        xhr.send("id_terapeutica=" + id_terapeutica + "&intervalo=" + intervalo + "&data_fim=" + data_fim);

        // verificar a resposta do servidor
        xhr.onload = function() {
            if (xhr.status == 200) {
                console.log(xhr.responseText); 
                if (xhr.responseText.includes("sucesso")) {
                    alert("Terapêutica atualizada com sucesso!");
                    modal.style.display = "none"; // fecha o modal
                    location.reload(); // recarrega a página
                } else {
                    alert("Erro ao atualizar a terapêutica: " + xhr.responseText);
                }
            } else {
                alert("Erro ao atualizar a terapêutica.");
            }
        };
    });

    </script>
</body>
</html>
