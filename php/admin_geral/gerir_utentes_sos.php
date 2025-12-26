<?php
session_start();

// Verifica se o utilizador está autenticado
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: ../login.php");
    exit;
}

require_once '../db_connection.php'; // Conexão com o banco de dados
$nome_utilizador = $_SESSION["nome"];
$success_message = $error_message = "";

// Listar todos os registros
$sql_list = "SELECT 
                tab_utente_medicamento.*, 
                tab_utente.nome AS nome_utente, 
                tab_medicamento.nome AS nome_medicamento 
             FROM 
                tab_utente_medicamento
             INNER JOIN 
                tab_utente ON tab_utente_medicamento.id_utente = tab_utente.id_utente
             INNER JOIN 
                tab_medicamento ON tab_utente_medicamento.id_medicamento = tab_medicamento.id_medicamento";
$result_list = $conn->query($sql_list);
?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <title>Gestão de Utentes e Medicamentos</title>
</head>
<body>
    <header class="admin-geral-header">
        <h1>Bem-vindo, <?php echo htmlspecialchars($nome_utilizador); ?>!</h1>
        <h2>Gerir Utentes SOS</h2>
    </header>
    <nav class="menuInic">
        <a href="admin_geral.php">Início</a>
        <a href="gerir_lares.php">Gerir Lares</a>
        <a href="gerir_admins.php">Gerir Administradores de Lares</a>
        <select id="consultasDropdown" class="menu-dropdown-eu" onchange="window.location.href=this.value;">
            <option value="" disabled selected>Consultas Gerais</option>
            <option value="gerir_medicamentos.php">Medicamentos</option>
            <option value="gerir_utentes_sos.php">Utentes SOS</option>
        </select>
        <a href="../logout.php">Sair</a>
    </nav>
    <main class="admin-geral-content">
        <h3>Utentes que tomam medicamentos SOS</h3>
        <table>
            <thead>
                <tr>
                    <th>Nome do Utente</th>
                    <th>Nome do Medicamento</th>
                    <th>Data Início</th>
                    <th>Data Fim</th>
                    <th>Dose Diária</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result_list->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nome_utente']); ?></td>
                        <td><?php echo htmlspecialchars($row['nome_medicamento']); ?></td>
                        <td><?php echo htmlspecialchars($row['data_inicio']); ?></td>
                        <td><?php echo htmlspecialchars($row['data_fim'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['dose_diaria']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>
