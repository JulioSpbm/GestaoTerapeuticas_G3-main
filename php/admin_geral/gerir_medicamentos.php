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

// Criar Novo Medicamento - Submissão do Formulário
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['criar'])) {
    $nome = $_POST['nome'];
    $principio_ativo = $_POST['principio_ativo'];
    $dose = $_POST['dose'];
    $marca = $_POST['marca'];
    $id_tipo_toma = $_POST['id_tipo_toma'];
    $preco = $_POST['preco'];
    $quantidade_caixa = $_POST['quantidade_caixa'];
    $sos = isset($_POST['sos']) ? 1 : 0;

    // Insere o novo registro no banco de dados
    $sql_insert = "INSERT INTO tab_medicamento (nome, principio_ativo, dose, marca, id_tipo_toma, preco, quantidade_caixa, sos) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("ssssdiii", $nome, $principio_ativo, $dose, $marca, $id_tipo_toma, $preco, $quantidade_caixa, $sos);

    if ($stmt->execute()) {
        $success_message = "Novo medicamento criado com sucesso!";
    } else {
        $error_message = "Erro ao criar o novo medicamento.";
    }
}

// Editar Medicamento - Atualizar Registro
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['guardar'])) {
    $id_medicamento = $_POST['id_medicamento'];
    $nome = $_POST['nome'];
    $principio_ativo = $_POST['principio_ativo'];
    $dose = $_POST['dose'];
    $marca = $_POST['marca'];
    $id_tipo_toma = $_POST['id_tipo_toma'];
    $preco = $_POST['preco'];
    $quantidade_caixa = $_POST['quantidade_caixa'];
    $sos = isset($_POST['sos']) ? 1 : 0;

    // Atualiza o registro no banco de dados
    $sql_update = "UPDATE tab_medicamento SET nome = ?, principio_ativo = ?, dose = ?, marca = ?, id_tipo_toma = ?, preco = ?, quantidade_caixa = ?, sos = ? WHERE id_medicamento = ?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ssssdiiii", $nome, $principio_ativo, $dose, $marca, $id_tipo_toma, $preco, $quantidade_caixa, $sos, $id_medicamento);

    if ($stmt->execute()) {
        $success_message = "Medicamento atualizado com sucesso!";
    } else {
        $error_message = "Erro ao atualizar o medicamento.";
    }
}

// Editar Medicamento - Carregar Dados no Formulário
if (isset($_GET['editar'])) {
    $edit_mode = true;
    $id_medicamento = $_GET['editar'];

    $sql = "SELECT * FROM tab_medicamento WHERE id_medicamento = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_medicamento);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    } else {
        $error_message = "Medicamento não encontrado.";
        $edit_mode = false;
    }
}

// Consulta para obter os tipos de toma
$sql_tipos_toma = "SELECT id_tipo_toma, nome FROM tab_tipo_toma";
$result_tipos_toma = $conn->query($sql_tipos_toma);

// Consulta para obter a quantidade em estoque
$sql_estoque = "SELECT id_medicamento, SUM(quantidade) AS quantidade_estoque FROM tab_estoque GROUP BY id_medicamento";
$result_estoque = $conn->query($sql_estoque);
$estoque_data = [];
while ($row = $result_estoque->fetch_assoc()) {
    $estoque_data[$row['id_medicamento']] = $row['quantidade_estoque'];
}

// Ativar Modo de Criação
if (isset($_GET['criar'])) {
    $create_mode = true;
}

// Consulta para buscar medicamentos normais (sos = 0)
$sql_normais = "SELECT m.*, t.nome AS tipo_toma_nome 
                FROM tab_medicamento m 
                LEFT JOIN tab_tipo_toma t ON m.id_tipo_toma = t.id_tipo_toma 
                WHERE m.sos = 0";
$result_normais = $conn->query($sql_normais);


// Consulta para buscar medicamentos SOS (sos = 1)
$sql_sos = "SELECT m.*, t.nome AS tipo_toma_nome 
            FROM tab_medicamento m 
            LEFT JOIN tab_tipo_toma t ON m.id_tipo_toma = t.id_tipo_toma 
            WHERE m.sos = 1";
$result_sos = $conn->query($sql_sos);

?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="icon" href="../../assets/imgs/favicon.ico" type="image/x-icon">
    <title>Administrador Geral - Gerir Medicamentos</title>
</head>
<body>
    <header class="admin-geral-header">
        <h1>Bem-vindo, <?php echo htmlspecialchars($nome_utilizador); ?>!</h1>
        <h2>Gerir Medicamentos</h2>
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
        <?php if (isset($success_message)): ?>
            <p style="color: green;"><?php echo $success_message; ?></p>
        <?php elseif (isset($error_message)): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <?php if ($edit_mode || $create_mode): ?>
            <div class="form-container">
                <h3><?php echo $edit_mode ? "Editar Medicamento" : "Criar Novo Medicamento"; ?></h3>
                <form method="POST" action="gerir_medicamentos.php">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id_medicamento" value="<?php echo htmlspecialchars($edit_data['id_medicamento']); ?>">
                    <?php endif; ?>
                    <label>Nome:</label>
                    <input type="text" name="nome" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['nome']) : ''; ?>" required>
                    <label>Princípio Ativo:</label>
                    <input type="text" name="principio_ativo" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['principio_ativo']) : ''; ?>" required>
                    <label>Dose:</label>
                    <input type="text" name="dose" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['dose']) : ''; ?>" required>
                    <label>Marca:</label>
                    <input type="text" name="marca" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['marca']) : ''; ?>" required>
                    <label>Tipo de Toma:</label>
                    <select name="id_tipo_toma" required>
                        <option value="" disabled <?php echo $edit_mode ? '' : 'selected'; ?>>Selecione o Tipo de Toma</option>
                        <?php while ($tipo_toma = $result_tipos_toma->fetch_assoc()): ?>
                            <option value="<?php echo $tipo_toma['id_tipo_toma']; ?>"
                                <?php echo ($edit_mode && $edit_data['id_tipo_toma'] == $tipo_toma['id_tipo_toma']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($tipo_toma['nome']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <label>Preço (€):</label>
                    <input type="number" step="0.01" name="preco" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['preco']) : ''; ?>" required>
                    <label>Quantidade por Caixa:</label>
                    <input type="number" name="quantidade_caixa" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['quantidade_caixa']) : ''; ?>" required>
                    <label>
                        Medicamento SOS:
                        <input type="checkbox" name="sos" value="1" <?php echo ($edit_mode && $edit_data['sos'] == 1) ? 'checked' : ''; ?>>
                    </label>
                    <br>
                    <button type="submit" name="<?php echo $edit_mode ? 'guardar' : 'criar'; ?>">Guardar</button>
                    <button type="button" onclick="window.location.href='gerir_medicamentos.php'">Voltar</button>
                </form>
            </div>
        <?php else: ?>
            <h3>Medicamentos Normais</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Princípio Ativo</th>
                        <th>Dose</th>
                        <th>Marca</th>
                        <th>Tipo de Toma</th>
                        <th>Preço</th>
                        <th>Quantidade por Caixa</th>
                        <th>Quantidade em Estoque</th>
                        <th>Editar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result_normais->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nome']); ?></td>
                            <td><?php echo htmlspecialchars($row['principio_ativo']); ?></td>
                            <td><?php echo htmlspecialchars($row['dose']); ?></td>
                            <td><?php echo htmlspecialchars($row['marca']); ?></td>
                            <td><?php echo htmlspecialchars($row['tipo_toma_nome']); ?></td>
                            <td><?php echo htmlspecialchars(number_format($row['preco'], 2)); ?> €</td>
                            <td><?php echo htmlspecialchars($row['quantidade_caixa']); ?></td>
                            <td><?php echo isset($estoque_data[$row['id_medicamento']]) ? htmlspecialchars($estoque_data[$row['id_medicamento']]) : '0'; ?></td>
                            <td class="actions">
                                <a href="gerir_medicamentos.php?editar=<?php echo $row['id_medicamento']; ?>">Editar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <br>
            <h3>Medicamentos SOS</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Princípio Ativo</th>
                        <th>Dose</th>
                        <th>Marca</th>
                        <th>Tipo de Toma</th>
                        <th>Preço</th>
                        <th>Quantidade por Caixa</th>
                        <th>Quantidade em Estoque</th>
                        <th>Editar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result_sos->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nome']); ?></td>
                            <td><?php echo htmlspecialchars($row['principio_ativo']); ?></td>
                            <td><?php echo htmlspecialchars($row['dose']); ?></td>
                            <td><?php echo htmlspecialchars($row['marca']); ?></td>
                            <td><?php echo htmlspecialchars($row['tipo_toma_nome']); ?></td>
                            <td><?php echo htmlspecialchars(number_format($row['preco'], 2)); ?> €</td>
                            <td><?php echo htmlspecialchars($row['quantidade_caixa']); ?></td>
                            <td><?php echo isset($estoque_data[$row['id_medicamento']]) ? htmlspecialchars($estoque_data[$row['id_medicamento']]) : '0'; ?></td>
                            <td class="actions">
                                <a href="gerir_medicamentos.php?editar=<?php echo $row['id_medicamento']; ?>">Editar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div class="buttons">
                <a href="gerir_medicamentos.php?criar">Criar Novo Medicamento</a>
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