<?php
session_start();

$nome_utilizador = $_SESSION["nome"];
require_once '../db_connection.php';

// Recupera o id_lar do utilizador logado
$id_lar = $_SESSION["id_lar"];

// Consulta para obter utentes do lar do utilizador logado
$query_utentes = "SELECT id_utente, nome FROM tab_utente WHERE id_lar = ?";
$stmt_utentes = $conn->prepare($query_utentes);
$stmt_utentes->bind_param("i", $id_lar);
$stmt_utentes->execute();
$result_utentes = $stmt_utentes->get_result();


// Consulta para obter todos os medicamentos
$query_medicamentos = "SELECT id_medicamento, nome, preco, quantidade_caixa FROM tab_medicamento";
$result_medicamentos = $conn->query($query_medicamentos);

?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encomenda de Medicamentos</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="icon" href="../../assets/imgs/favicon.ico" type="image/x-icon">
</head>
<body>
    <header class="admin-geral-header">
        <h1>Bem-vindo, <?php echo htmlspecialchars($nome_utilizador); ?>!</h1>
        <h2>Painel do Administrador Lar</h2>
    </header>

    <nav class="menuInic">
        <a href="admin_lar.php">Início</a>
        <a href="gerir_tecnicos.php">Gerir Técnicos</a>
        <a href="gerir_utentes.php">Gerir Utentes</a>
        <div class="menu-dropdown">
            <button class="dropbtn">Área Encomendas</button>
            <div class="menu-dropdown-content">
                <a href="encomendas.php">Encomendar</a>
                <a href="encomenda.php">Encomendas</a>
                <a href="faturas.php">Faturas</a>
            </div>
        </div>
        <a href="../logout.php">Sair</a>
    </nav>

    <?php
    // Obter o ID do lar da sessão
            $id_lar = $_SESSION["id_lar"];

            // Consultar o nome do lar com base no ID
            $query = "SELECT nome 
                      FROM tab_lar 
                      WHERE id_lar = ?";

            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $id_lar);
            // Executar a consulta
            $stmt->execute();

            // Obter o resultado
            $stmt->bind_result($nome_lar);
            $stmt->fetch();

            // Fechar a consulta
            $stmt->close();
    ?>

    <main class="admin-geral-content">
        <form method="POST" action="processar_encomenda.php" class="form-encomenda">
            <h2>Encomendar Medicamentos para <?= $nome_lar ?></h2>

            <label for="utente">Escolha o Utente:</label>
            <select name="id_utente" id="utente" required onchange="carregarMedicamentosExistentes(this.value)">
                <option value="">Selecione o Utente</option>
                <?php while ($utente = $result_utentes->fetch_assoc()): ?>
                    <option value="<?= $utente['id_utente'] ?>">
                        <?= htmlspecialchars($utente['nome']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <div id="medicamentos-existentes"></div>

            <label for="medicamentos">Encomendar Medicamentos:</label>
            <div id="medicamento-group">
                <div class="medicamento-item">
                    <select name="medicamentos[]" class="medicamento-dropdown" onchange="atualizarQuantidadeCaixa(this)">
                        <option value="">Selecione o Medicamento</option>
                        <?php while ($medicamento = $result_medicamentos->fetch_assoc()): ?>
                            <option value="<?= $medicamento['id_medicamento'] ?>" data-preco="<?= $medicamento['preco'] ?>" data-quantidade-caixa="<?= $medicamento['quantidade_caixa'] ?>">
                                <?= htmlspecialchars($medicamento['nome']) ?> - <?= number_format($medicamento['preco'], 2, ',', '') ?> &euro;
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <label for="quantidade">Quantidade:</label>
                    <input type="number" name="quantidades[]" min="1" value="1" class="quantidade-box">
                    <div class="quantidade-caixa-info" style="margin-top: 5px; font-size: 0.9em; color: #555;">
                        Quantidade por caixa: <span class="quantidade-caixa">-</span>
                    </div>
                </div>
            </div>

            <button type="button" onclick="adicionarMedicamento()">Adicionar Mais Medicamentos</button>
            <button type="button" onclick="removerMedicamento()">Remover Medicamento</button>

            <h2>Total: <span id="totalEncomenda">0,00</span> &euro;</h2>
            <div class="button-group">
                <button type="submit" name="encomendar">Encomendar</button>
            </div>
        </form>

        <script>
            function atualizarQuantidadeCaixa(element) {
        const selectedOption = element.options[element.selectedIndex];
        const quantidadeCaixa = selectedOption.getAttribute('data-quantidade-caixa') || '-';
        const quantidadeCaixaInfo = element.closest('.medicamento-item').querySelector('.quantidade-caixa');
        quantidadeCaixaInfo.textContent = quantidadeCaixa;
    }

    function adicionarMedicamento() {
        const grupo = document.getElementById('medicamento-group');
        const novoMedicamento = grupo.firstElementChild.cloneNode(true);
        const dropdown = novoMedicamento.querySelector('.medicamento-dropdown');
        const quantidadeBox = novoMedicamento.querySelector('.quantidade-box');

        dropdown.value = '';
        quantidadeBox.value = '1';

        dropdown.addEventListener('change', atualizarTotal);
        dropdown.addEventListener('change', atualizarQuantidadeCaixa);
        quantidadeBox.addEventListener('input', atualizarTotal);

        grupo.appendChild(novoMedicamento);
        atualizarTotal();
    }

    function atualizarTotal() {
        let total = 0;
        const medicamentos = document.querySelectorAll('.medicamento-dropdown');
        const quantidades = document.querySelectorAll('.quantidade-box');

        medicamentos.forEach((medicamento, index) => {
            const preco = parseFloat(medicamento.options[medicamento.selectedIndex].dataset.preco || 0);
            const quantidade = parseInt(quantidades[index].value, 10) || 0;
            total += preco * quantidade;
        });

        document.getElementById('totalEncomenda').textContent = total.toFixed(2).replace('.', ',');
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.medicamento-dropdown').forEach(dropdown => {
            dropdown.addEventListener('change', atualizarTotal);
        });
        document.querySelectorAll('.quantidade-box').forEach(input => {
            input.addEventListener('input', atualizarTotal);
        });
        atualizarTotal();
    });

    function carregarMedicamentosExistentes(idUtente) {
        if (idUtente === '') {
            document.getElementById('medicamentos-existentes').innerHTML = '';
            return;
        }

        fetch(`carregar_medicamentos.php?id_utente=${idUtente}`)
            .then(response => response.json())
            .then(data => {
                let medicamentosHtml = '<h4>Medicamentos do Utente:</h4>';
                data.forEach(item => {
                    medicamentosHtml += `
                        <div class="medicamento-item">
                            <label>${item.nome} - ${item.preco.toFixed(2).replace('.', ',')} €</label>
                            <label>Quantidade Existente: ${item.quantidade}</label>
                        </div>
                    `;
                });
                document.getElementById('medicamentos-existentes').innerHTML = medicamentosHtml;
                atualizarTotal();
            });
    }

            function removerMedicamento() {
                const grupo = document.getElementById('medicamento-group');
                if (grupo.children.length > 1) {
                    grupo.lastElementChild.remove();
                    atualizarTotal();
                }
            }
        </script>

    </main>

    <footer>
        <p>&copy; <?= date("Y") ?> Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>
</body>
</html>
