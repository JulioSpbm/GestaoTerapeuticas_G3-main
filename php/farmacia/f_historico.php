<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmácia</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="icon" href="../../assets/imgs/farmacia.ico" type="image/x-icon">
</head>
<body>
    <header class="header_pag_farm">
        <h1>Medicamentos & Injeções, SA</h1>
        <p>Fármacia e Bem-Estar!</p>
    </header>

    <nav class="menuFarm">
        <a href="farmacia.php">Início</a>
        <a class="eu" href="f_historico.php">Histórico encomendas</a>
    </nav>
    <br>
    <main class="farmacia-content">
        <h2>Consultar Histórico Encomendas</h2>

        <form id="form-historico">
            <label for="tipo">Tipo:</label>
            <select id="tipo" name="tipo">
                <option value="utente">Utente</option>
                <option value="lar">Lar</option>
                <option value="medicamento">Medicamento</option>
            </select>
            <label for="id">Nome:</label>
            <select id="id" name="id" required>
                <!-- As opções serão carregadas dinamicamente -->
            </select>
            <label for="inicio">Início:</label>
            <input type="date" id="inicio" name="inicio">
            <label for="fim">Fim:</label>
            <input type="date" id="fim" name="fim">
            <button type="submit">Consultar Histórico</button> 
        </form>

        <table id="tabela-historico">
            <thead>
                <tr>
                    <th>Nº de encomenda</th>
                    <th>Data</th>
                    <th>Lar</th>
                    <th>Utente</th>
                    <th>NIF Utente</th>
                    <th>Medicamento</th>
                    <th>Quantidade</th>
                    <th>Preço Total (€)</th>
                    <th>Estado</th>
                    <th>Fatura</th>
                </tr>
            </thead>
            <tbody>
                <!-- Linhas serão carregadas dinamicamente -->
            </tbody>
        </table>
    </main>
    <br>


    <script src="h_script.js"></script>

    <footer class="footerFarm">
        <p>&copy; <?php echo date("Y"); ?> Medicamentos & Injeções SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@medicamentosinjecoes.com">info@medicamentosinjecoes.com</a></p>
    </footer>
</body>
</html>
