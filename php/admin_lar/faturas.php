<?php
    session_start();

    if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
        header("Location: ../login.php");
        exit;
    }
    require_once '../db_connection.php';
    $nome_utilizador = $_SESSION["nome"];
    // Obtém o id_lar do utilizador logado
    $id_lar_admin = $_SESSION['id_lar']; // Supondo que o id_lar do utilizador está armazenado na sessão

    // Procura as faturas para o id_lar do administrador logado
    $sql_faturas = "SELECT f.id_fatura, l.nome AS nome_lar, u.nome AS nome_utente, m.nome AS nome_medicamento, 
                           f.quantidade, f.preco_total
                    FROM tab_fatura f
                    INNER JOIN tab_lar l ON f.id_lar = l.id_lar
                    INNER JOIN tab_utente u ON f.id_utente = u.id_utente
                    INNER JOIN tab_medicamento m ON f.id_medicamento = m.id_medicamento
                    WHERE f.id_lar = ?  -- Filtra pelas faturas do id_lar do admin
                    ORDER BY f.id_fatura DESC";

    // Prepara a consulta
    $stmt = $conn->prepare($sql_faturas);
    $stmt->bind_param("i", $id_lar_admin); // Binding do parâmetro id_lar

    // Executa a consulta
    $stmt->execute();
    $result_faturas = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-pt">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../../css/style.css">
        <link rel="icon" href="../../assets/imgs/favicon.ico" type="image/x-icon">
        <title>Administrador Lar</title>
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
            <h2>Lista de Faturas</h2>

            <?php if ($result_faturas->num_rows > 0): ?>
                <table class="table-faturas">
                    <thead>
                        <tr>
                            <th>ID Fatura</th>
                            <th>Lar</th>
                            <th>Utente</th>
                            <th>Medicamento</th>
                            <th>Quantidade</th>
                            <th>Preço Total (€)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($fatura = $result_faturas->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($fatura['id_fatura']) ?></td>
                                <td><?= htmlspecialchars($fatura['nome_lar']) ?></td>
                                <td><?= htmlspecialchars($fatura['nome_utente']) ?></td>
                                <td><?= htmlspecialchars($fatura['nome_medicamento']) ?></td>
                                <td><?= htmlspecialchars($fatura['quantidade']) ?></td>
                                <td><?= number_format($fatura['preco_total'], 2, ',', '') ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Não foram encontradas faturas.</p>
            <?php endif; ?>

        </main>
    </body>
    <footer>
            <p>&copy; <?php echo date("Y"); ?> Rodas & Bengalas SA. Todos os direitos reservados.</p>
            <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
        </footer>
</html>
