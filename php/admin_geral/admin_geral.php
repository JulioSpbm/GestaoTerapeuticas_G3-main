<?php
session_start();

// Verifica se o utilizador está autenticado
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: ../login.php");
    exit;
}

// A partir daqui, o utilizador está autenticado
$nome_utilizador = $_SESSION["nome"];

// Inclui a conexão ao banco de dados
require_once '../db_connection.php';

// Consulta para número total de utentes
$sql_utentes = "SELECT COUNT(*) AS total_utentes FROM tab_utente";
$result_utentes = $conn->query($sql_utentes);
$total_utentes = $result_utentes->fetch_assoc()['total_utentes'];

// Consulta para número total de medicamentos
$sql_medicamentos = "SELECT COUNT(*) AS total_medicamentos FROM tab_medicamento";
$result_medicamentos = $conn->query($sql_medicamentos);
$total_medicamentos = $result_medicamentos->fetch_assoc()['total_medicamentos'];

// Consulta para o número total de lares
$sql_total_lares = "SELECT COUNT(*) AS total_lares FROM tab_lar";
$result_total_lares = $conn->query($sql_total_lares);
$total_lares = $result_total_lares->fetch_assoc()['total_lares'];

// Consulta para o número de lares abertos (ativo = 1)
$sql_lares_abertos = "SELECT COUNT(*) AS lares_abertos FROM tab_lar WHERE ativo = 1";
$result_lares_abertos = $conn->query($sql_lares_abertos);
$lares_abertos = $result_lares_abertos->fetch_assoc()['lares_abertos'];

// Consulta para o número de lares fechados (ativo = 0)
$sql_lares_fechados = "SELECT COUNT(*) AS lares_fechados FROM tab_lar WHERE ativo = 0";
$result_lares_fechados = $conn->query($sql_lares_fechados);
$lares_fechados = $result_lares_fechados->fetch_assoc()['lares_fechados'];

// Consulta para o número total de administradores de lares
$sql_total_admins = "SELECT COUNT(*) AS total_admins FROM tab_utilizador WHERE id_tipo_utilizador = 2";
$result_total_admins = $conn->query($sql_total_admins);
$total_admins = $result_total_admins->fetch_assoc()['total_admins'];

// Consulta para o número total de técnicos
$sql_total_tecnicos = "SELECT COUNT(*) AS total_tecnicos FROM tab_utilizador WHERE id_tipo_utilizador = 1";
$result_total_tecnicos = $conn->query($sql_total_tecnicos);
$total_tecnicos = $result_total_tecnicos->fetch_assoc()['total_tecnicos'];
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="icon" href="../../assets/imgs/favicon.ico" type="image/x-icon">
    <title>Administrador Geral</title>
</head>
<body>
    <header class="admin-geral-header">
        <h1>Bem-vindo, <?php echo htmlspecialchars($nome_utilizador); ?>!</h1>
        <h2>Painel do Administrador Geral</h2>
    </header>
    <nav class="menuInic">
        <a class="eu" href="admin_geral.php">Início</a>
        <a href="gerir_lares.php">Gerir Lares</a>
        <a href="gerir_admins.php">Gerir Administradores de Lares</a>
        <select id="consultasDropdown" class="menu-dropdown" onchange="window.location.href=this.value;">
            <option value="" disabled selected>Consultas Gerais</option>
            <option value="gerir_medicamentos.php">Medicamentos</option>
            <option value="gerir_utentes_sos.php">Utentes SOS</option>
        </select>
        <a href="../logout.php">Sair</a>
    </nav>
    <!-- Informações gerais -->
    <main class="admin-geral-content">
        <div class="container">
            <div class="left-panel">
                <div class="info-box">
                    <h3>Total de Utentes</h3>
                    <p><?php echo $total_utentes; ?></p>
                </div>
                <div class="info-box">
                    <h3>Total de Lares Abertos</h3>
                    <p><?php echo $lares_abertos; ?></p>
                </div>
                <div class="info-box">
                    <h3>Total de Lares Fechados</h3>
                    <p><?php echo $lares_fechados; ?></p>
                </div>
            </div>
            <div class="right-panel">
                <div class="info-box">
                    <h3>Total de Tipos de Medicamentos</h3>
                    <p><?php echo $total_medicamentos; ?></p>
                </div>
                <div class="info-box">
                    <h3>Total de Administradores de Lares</h3>
                    <p><?php echo $total_admins; ?></p>
                </div>
                <div class="info-box">
                    <h3>Total de Técnicos</h3>
                    <p><?php echo $total_tecnicos; ?></p>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>
</body>
</html>
<?php
// Fecha a conexão com o banco de dados
$conn->close();
?>
