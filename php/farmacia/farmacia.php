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
        <a class="eu" href="farmacia.php">Início</a>
        <a href="f_historico.php">Histórico encomendas</a>
    </nav>
    <br>
    <main class="farmacia-content">
        <h2>Consultar Encomendas</h2>
        <table id="tabela-encomendas">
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
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <!-- Linhas serão carregadas dinamicamente -->
            </tbody>
        </table>
    </main>
    <br>

    <script src="f_script.js"></script>

    <footer class="footerFarm">
        <p>&copy; <?php echo date("Y"); ?> Medicamentos & Injeções SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@medicamentosinjecoes.com">info@medicamentosinjecoes.com</a></p>
    </footer>
</body>
</html>
