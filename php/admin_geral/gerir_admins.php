<?php
session_start(); // Inicia a sessão

// Verifica se o utilizador está autenticado
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: ../login.php"); // Redireciona para o login
    exit;
}

// A partir daqui, o utilizador está autenticado
$nome_utilizador = $_SESSION["nome"];

// Inclui o ficheiro de conexão com o banco de dados
require_once '../db_connection.php'; // Ajuste o caminho conforme necessário

// Inicializa variáveis
$edit_mode = false;
$create_mode = false;
$edit_data = [];

// Criar Novo Admin - Submissão do Formulário
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['criar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);
    $id_lar = $_POST['id_lar'];

    // Insere o novo registro no banco de dados
    $sql_insert = "INSERT INTO tab_utilizador (nome, email, senha, id_tipo_utilizador, id_lar) VALUES (?, ?, ?, 2, ?)";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("sssi", $nome, $email, $senha, $id_lar);

    if ($stmt->execute()) {
        $success_message = "Novo administrador criado com sucesso!";
    } else {
        $error_message = "Erro ao criar o novo administrador.";
    }
}

// Editar Admin - Atualizar Registro
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['guardar'])) {
    $id_utilizador = $_POST['id_utilizador'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $id_lar = $_POST['id_lar'];

    // Atualiza o registro no banco de dados
    $sql_update = "UPDATE tab_utilizador SET nome = ?, email = ?, id_lar = ? WHERE id_utilizador = ? AND id_tipo_utilizador = 2";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ssii", $nome, $email, $id_lar, $id_utilizador);

    if ($stmt->execute()) {
        $success_message = "Registro atualizado com sucesso!";
    } else {
        $error_message = "Erro ao atualizar o registro.";
    }
}

// Editar Admin - Carregar Dados no Formulário
if (isset($_GET['editar'])) {
    $edit_mode = true;
    $id_utilizador = $_GET['editar'];

    $sql = "SELECT * FROM tab_utilizador WHERE id_utilizador = ? AND id_tipo_utilizador = 2";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_utilizador);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    } else {
        $error_message = "Registro não encontrado.";
        $edit_mode = false;
    }
}

// Ativar Modo de Criação
if (isset($_GET['criar'])) {
    $create_mode = true;
}

// Consulta para buscar todos os registros de administradores
$sql = "SELECT u.id_utilizador, u.nome AS nome_admin, u.email, l.nome AS nome_lar, l.ativo AS estado_lar
        FROM tab_utilizador u
        LEFT JOIN tab_lar l ON u.id_lar = l.id_lar
        WHERE u.id_tipo_utilizador = 2";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="icon" href="../../assets/imgs/favicon.ico"  type="image/x-icon">
    <title>Administrador Geral</title>
</head>
<body>
    <header class="admin-geral-header">
        <h1>Bem-vindo, <?php echo htmlspecialchars($nome_utilizador); ?>!</h1>
        <h2>Gerir Administradores</h2>
    </header>
    <nav class="menuInic">
        <a href="admin_geral.php">Início</a>
        <a href="gerir_lares.php">Gerir Lares</a>
        <a class="eu" href="gerir_admins.php">Gerir Administradores de Lares</a>
        <select id="consultasDropdown" class="menu-dropdown" onchange="window.location.href=this.value;">
            <option value="" disabled selected>Consultas Gerais</option>
            <option value="gerir_medicamentos.php">Medicamentos</option>
            <option value="gerir_utentes_sos.php">Utentes SOS</option>
        </select>
        <a href="../logout.php">Sair</a>
    </nav>
    <main class="admin-geral-content">
        <?php if (isset($success_message)): ?>
            <p style="color: green;"><?php echo $success_message; ?></p>
        <?php elseif (isset($error_message)): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <?php if ($edit_mode || $create_mode): ?>
            <!-- Formulário de Criação ou Edição -->
            <div class="form-container">
                <h3><?php echo $edit_mode ? "Editar Administrador" : "Criar Novo Administrador"; ?></h3>
                <form method="POST" action="gerir_admins.php">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id_utilizador" value="<?php echo htmlspecialchars($edit_data['id_utilizador']); ?>">
                    <?php endif; ?>
                    <label>Nome:</label>
                    <input type="text" name="nome" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['nome']) : ''; ?>" required>
                    <label>Email:</label>
                    <input type="email" name="email" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['email']) : ''; ?>" required>
                    <?php if (!$edit_mode): ?>
                        <label>Senha:</label>
                        <input type="password" name="senha" required>
                    <?php endif; ?>
                    <label>Lar:</label>
                    <select name="id_lar" required>
                        <option value="">Selecione um lar</option>
                        <?php
                        // Consulta para selecionar apenas lares abertos
                        $lares = $conn->query("SELECT id_lar, nome FROM tab_lar WHERE ativo = 1");
                        while ($lar = $lares->fetch_assoc()):
                        ?>
                            <option value="<?php echo $lar['id_lar']; ?>" <?php echo $edit_mode && $edit_data['id_lar'] == $lar['id_lar'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($lar['nome']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <button type="submit" name="<?php echo $edit_mode ? 'guardar' : 'criar'; ?>">Guardar</button>
                    <button type="button" onclick="window.location.href='gerir_admins.php'">Voltar</button>
                </form>
            </div>
        <?php else: ?>
            <!-- Tabela de Administradores -->
            <h3>Lista de Administradores de Lares</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Lar Associado</th>
                        <th>Editar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nome_admin']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td>
                                <?php 
                                if ($row['estado_lar'] == 0) {
                                    echo htmlspecialchars($row['nome_lar']) . " <span style='color: red;'>(Lar Fechado)</span>";
                                } else {
                                    echo htmlspecialchars($row['nome_lar']);
                                }
                                ?>
                            </td>
                            <td class="actions">
                                <a href="gerir_admins.php?editar=<?php echo $row['id_utilizador']; ?>">Editar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div class="buttons">
                <a href="gerir_admins.php?criar">Criar Novo Administrador de Lar</a>
            </div>
        <?php endif; ?>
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
