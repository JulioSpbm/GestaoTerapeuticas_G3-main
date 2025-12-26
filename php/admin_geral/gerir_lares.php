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

// Criar Novo Lar - Submissão do Formulário
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['criar'])) {
    $nome = $_POST['nome'];
    $endereco = $_POST['endereco'];
    $telefone = $_POST['telefone'];

    // Insere o novo registro no banco de dados (ativo por padrão)
    $sql_insert = "INSERT INTO tab_lar (nome, endereco, telefone, ativo) VALUES (?, ?, ?, 1)";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("sss", $nome, $endereco, $telefone);

    if ($stmt->execute()) {
        $success_message = "Novo lar criado com sucesso!";
    } else {
        $error_message = "Erro ao criar o novo lar.";
    }
}

// Editar Lar - Atualizar Registro
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['guardar'])) {
    $id_lar = $_POST['id_lar'];
    $nome = $_POST['nome'];
    $endereco = $_POST['endereco'];
    $telefone = $_POST['telefone'];
    $ativo = isset($_POST['ativo']) ? 0 : 1; // Define o valor com base na checkbox

    // Atualiza o registro no banco de dados
    $sql_update = "UPDATE tab_lar SET nome = ?, endereco = ?, telefone = ?, ativo = ? WHERE id_lar = ?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("sssii", $nome, $endereco, $telefone, $ativo, $id_lar);

    if ($stmt->execute()) {
        $success_message = "Registro atualizado com sucesso!";
    } else {
        $error_message = "Erro ao atualizar o registro.";
    }
}

// Editar Lar - Carregar Dados no Formulário
if (isset($_GET['editar'])) {
    $edit_mode = true;
    $id_lar = $_GET['editar'];

    $sql = "SELECT * FROM tab_lar WHERE id_lar = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_lar);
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

// Reabrir Lar - Atualizar Status
if (isset($_GET['reabrir'])) {
    $id_lar = $_GET['reabrir'];

    // Atualiza o status para aberto (ativo = 1)
    $sql_reabrir = "UPDATE tab_lar SET ativo = 1 WHERE id_lar = ?";
    $stmt = $conn->prepare($sql_reabrir);
    $stmt->bind_param("i", $id_lar);

    if ($stmt->execute()) {
        $success_message = "Lar reaberto com sucesso!";
    } else {
        $error_message = "Erro ao reabrir o lar.";
    }
}

// Consulta para buscar lares abertos
$sql_abertos = "SELECT 
                    tab_lar.id_lar, 
                    tab_lar.nome, 
                    tab_lar.endereco, 
                    tab_lar.telefone, 
                    COUNT(DISTINCT tab_utente.id_utente) AS num_utentes, 
                    COUNT(DISTINCT CASE WHEN tab_utilizador.id_tipo_utilizador = 1 THEN tab_utilizador.id_utilizador END) AS num_tecnicos
                FROM 
                    tab_lar 
                LEFT JOIN 
                    tab_utente ON tab_lar.id_lar = tab_utente.id_lar 
                LEFT JOIN 
                    tab_utilizador ON tab_lar.id_lar = tab_utilizador.id_lar 
                WHERE 
                    tab_lar.ativo = 1
                GROUP BY 
                    tab_lar.id_lar, tab_lar.nome, tab_lar.endereco, tab_lar.telefone";
$result_abertos = $conn->query($sql_abertos);

// Consulta para buscar lares fechados
$sql_fechados = "SELECT 
                    tab_lar.id_lar, 
                    tab_lar.nome, 
                    tab_lar.endereco, 
                    tab_lar.telefone, 
                    COUNT(DISTINCT tab_utente.id_utente) AS num_utentes, 
                    COUNT(DISTINCT CASE WHEN tab_utilizador.id_tipo_utilizador = 1 THEN tab_utilizador.id_utilizador END) AS num_tecnicos
                FROM 
                    tab_lar 
                LEFT JOIN 
                    tab_utente ON tab_lar.id_lar = tab_utente.id_lar 
                LEFT JOIN 
                    tab_utilizador ON tab_lar.id_lar = tab_utilizador.id_lar 
                WHERE 
                    tab_lar.ativo = 0
                GROUP BY 
                    tab_lar.id_lar, tab_lar.nome, tab_lar.endereco, tab_lar.telefone";
$result_fechados = $conn->query($sql_fechados);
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
        <h2>Gerir Lares</h2>
    </header>
    <nav class="menuInic">
        <a href="admin_geral.php">Início</a>
        <a class="eu" href="gerir_lares.php">Gerir Lares</a>
        <a href="gerir_admins.php">Gerir Administradores de Lares</a>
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
            <div class="form-container">
                <h3><?php echo $edit_mode ? "Editar Lar" : "Criar Novo Lar"; ?></h3>
                <form method="POST" action="gerir_lares.php">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id_lar" value="<?php echo htmlspecialchars($edit_data['id_lar']); ?>">
                    <?php endif; ?>
                    <label>Nome:</label>
                    <input type="text" name="nome" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['nome']) : ''; ?>" required>
                    <label>Endereço:</label>
                    <input type="text" name="endereco" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['endereco']) : ''; ?>">
                    <label>Telefone:</label>
                    <input type="text" name="telefone" pattern="\d{9}" title="O telefone deve ter exatamente 9 dígitos" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['telefone']) : ''; ?>" required>
                    <?php if ($edit_mode): ?>
                        <label for="ativo">Fechar Lar:</label>
                        <input type="checkbox" id="ativo" name="ativo" value="0" <?php echo $edit_data['ativo'] == 0 ? 'checked' : ''; ?>>
                    <?php endif; ?>
                    <br>
                    <button type="submit" name="<?php echo $edit_mode ? 'guardar' : 'criar'; ?>">Guardar</button>
                    <button type="button" onclick="window.location.href='gerir_lares.php'">Voltar</button>
                </form>
            </div>
        <?php else: ?>
            <h3>Lista de Lares</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Endereço</th>
                        <th>Telefone</th>
                        <th>Nº de Técnicos</th>
                        <th>Nº de Utentes</th>
                        <th>Status</th>
                        <th>Editar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result_abertos->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nome']); ?></td>
                            <td><?php echo htmlspecialchars($row['endereco']); ?></td>
                            <td><?php echo htmlspecialchars($row['telefone']); ?></td>
                            <td><?php echo htmlspecialchars($row['num_tecnicos']); ?></td>
                            <td><?php echo htmlspecialchars($row['num_utentes']); ?></td>
                            <td>Em Funcionamento</td>
                            <td class="actions">
                                <a href="gerir_lares.php?editar=<?php echo $row['id_lar']; ?>">Editar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div class="buttons">
                <a href="gerir_lares.php?criar">Criar Novo Lar</a>
            </div>
            <br>
            <h3>Lares Fechados</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Endereço</th>
                        <th>Telefone</th>
                        <th>Nº de Técnicos</th>
                        <th>Nº de Utentes</th>
                        <th>Status</th>
                        <th>Reabrir Lar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result_fechados->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nome']); ?></td>
                            <td><?php echo htmlspecialchars($row['endereco']); ?></td>
                            <td><?php echo htmlspecialchars($row['telefone']); ?></td>
                            <td><?php echo htmlspecialchars($row['num_tecnicos']); ?></td>
                            <td><?php echo htmlspecialchars($row['num_utentes']); ?></td>
                            <td>Fechado</td>
                            <td class="actions">
                                <!-- Botão para reabrir -->
                                <button onclick="confirmReopen(<?php echo $row['id_lar']; ?>)">Reabrir</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>
</body>
</html>
<script>
    // Função para mostrar o pop-up de confirmação
    function confirmReopen(id_lar) {
        if (confirm("Tem certeza que deseja reabrir este lar?")) {
            // Se o usuário confirmar, redireciona para a página de reabrir
            window.location.href = "gerir_lares.php?reabrir=" + id_lar;
        }
    }
</script>
<?php
$conn->close(); // Fecha a conexão com o banco de dados
?>
