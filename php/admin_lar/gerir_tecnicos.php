<?php
    session_start();

    // Verifica se o utilizador está logado
    if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
        header("Location: ../login.php");
        exit;
    }

    require_once '../db_connection.php';
    $nome_utilizador = $_SESSION["nome"];
    // Recupera o id_lar do administrador logado
    $id_lar_admin = $_SESSION['id_lar'];  // A variável que contém o id do lar do administrador

    // Consulta todos os registos da tabela tab_utilizador com id_tipo_utilizador = 1 e id_lar igual ao do administrador
    $sql = "SELECT u.id_utilizador, u.nome, u.email, l.nome AS lar_nome 
            FROM tab_utilizador u 
            JOIN tab_lar l ON u.id_lar = l.id_lar 
            WHERE u.id_tipo_utilizador = 1 AND u.id_lar = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_lar_admin); // Passa o id_lar_admin para a consulta
    $stmt->execute();
    $result = $stmt->get_result();

    $edit_mode = false;
    $create_mode = false;
    $edit_data = [];

    // Criar Novo Utilizador - Formulário
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['criar'])) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // Hash da senha

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert('Formato de email inválido.'); window.history.back();</script>";
            exit;
        }

        // Insere o novo técnico na base de dados
        $sql_insert = "INSERT INTO tab_utilizador (nome, email, senha, id_tipo_utilizador, id_lar) VALUES (?, ?, ?, 1, ?)";
        $stmt = $conn->prepare($sql_insert);
        $stmt->bind_param("sssi", $nome, $email, $senha, $id_lar_admin); // A associação é feita pelo id_lar_admin

        if ($stmt->execute()) {
            echo "<script>alert('Técnico criado com sucesso!'); window.location.href='gerir_tecnicos.php';</script>";
        } else {
            echo "<script>alert('Erro ao criar Técnico.'); window.history.back();</script>";
        }
    }

    // Editar Técnico
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['guardar'])) {
        $id_utilizador = $_POST['id_utilizador'];
        $nome = $_POST['nome'];
        $email = $_POST['email'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert('Formato de email inválido.'); window.history.back();</script>";
            exit;
        }

        // Atualiza o registo 
        $sql_update = "UPDATE tab_utilizador SET nome = ?, email = ?, id_lar = ? WHERE id_utilizador = ? AND id_tipo_utilizador = 1";
        $stmt = $conn->prepare($sql_update);
        $stmt->bind_param("ssii", $nome, $email, $id_lar_admin, $id_utilizador); // Utiliza o id_lar_admin para atualizar

        if ($stmt->execute()) {
            echo "<script>alert('Técnico atualizado com sucesso!'); window.location.href='gerir_tecnicos.php';</script>";
        } else {
            echo "<script>alert('Erro ao atualizar Técnico.'); window.history.back();</script>";
        }
    }

    // Remover Técnico
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['remover'])) {
        $id_utilizador = $_POST['id_utilizador'];

        // Remove o registo da base de dados
        $sql_delete = "DELETE FROM tab_utilizador WHERE id_utilizador = ? AND id_tipo_utilizador = 1";
        $stmt = $conn->prepare($sql_delete);
        $stmt->bind_param("i", $id_utilizador);

        if ($stmt->execute()) {
            echo "<script>alert('Técnico removido com sucesso!'); window.location.href='gerir_tecnicos.php';</script>";
        } else {
            echo "<script>alert('Erro ao remover Técnico.'); window.history.back();</script>";
        }
    }

    // Editar Técnico 
    if (isset($_GET['editar'])) {
        $edit_mode = true;
        $id_utilizador = $_GET['editar'];

        $sql = "SELECT * FROM tab_utilizador WHERE id_utilizador = ? AND id_tipo_utilizador = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_utilizador);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $edit_data = $result->fetch_assoc();
        } else {
            $edit_mode = false;
        }
    }

    // Ativar Modo de Criação
    if (isset($_GET['criar'])) {
        $create_mode = true;
    }

?>

<!DOCTYPE html>
<html lang="pt-pt">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Início</title>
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
            <?php if ($edit_mode || $create_mode): ?>
                <div class="form-container">
                    <h3><?php echo $edit_mode ? "Editar Técnico" : "Criar Novo Técnico"; ?></h3>
                    <form method="POST" action="gerir_tecnicos.php">
                        <?php if ($edit_mode): ?>
                            <input type="hidden" name="id_utilizador" value="<?php echo htmlspecialchars($edit_data['id_utilizador']); ?>">
                        <?php endif; ?>
                        <label>Nome:</label>
                        <input type="text" name="nome" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['nome']) : ''; ?>" required>
                        <label>Email:</label>
                        <input type="email" name="email" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['email']) : ''; ?>" required>
                        <?php if (!$edit_mode): ?>
                            <label>Palavra-Passe:</label>
                            <input type="password" name="senha" required>
                        <?php endif; ?>
                        <div class="button-group">
                            <button type="submit" name="<?php echo $edit_mode ? 'guardar' : 'criar'; ?>">Guardar</button>
                            <button type="button" onclick="window.location.href='gerir_tecnicos.php'">Voltar</button>
                            <?php if ($edit_mode): ?>
                                <button type="submit" name="remover" onclick="return confirm('Tem a certeza que deseja remover este técnico?');">Remover</button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <h3>Lista de Técnicos</h3>
                <table>
                    <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Lar</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nome']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['lar_nome']); ?></td>
                            <td class="actions">
                                <a href="gerir_tecnicos.php?editar=<?php echo $row['id_utilizador']; ?>">Editar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                <div class="buttons">
                    <a href="gerir_tecnicos.php?criar">Criar Novo Técnico</a>
                </div>
            <?php endif; ?>
        </main>
    </body>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>
</html>

<?php
$conn->close();
?>