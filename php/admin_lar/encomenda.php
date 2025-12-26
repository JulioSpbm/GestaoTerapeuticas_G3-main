<?php
session_start(); // Inicia a sessão

// Verifica se o utilizador está autenticado
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: ../login.php"); // Redireciona para o login
    exit;
}

// A partir daqui, o utilizador está autenticado
$nome_utilizador = $_SESSION["nome"];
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

    <main class="admin-geral-content">
        <h2>Tabela de Encomendas</h2>
        <table id="tabela-encomendas">
            <thead>
                <tr>
                    <th>Nº de Encomenda</th>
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

    <script src="../farmacia/encomenda.js"></script>

    <footer>
        <p>&copy; <?= date("Y") ?> Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>
</body>
</html>
