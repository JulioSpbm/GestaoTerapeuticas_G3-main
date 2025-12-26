<?php
    session_start();

    $nome_utilizador = $_SESSION["nome"];
    require_once '../db_connection.php';
    $id_lar = $_SESSION["id_lar"];

    $edit_mode = false;
    $create_mode = false;
    $edit_data = [];

    // Criar Novo Utente
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['criar'])) {
        $nome = $_POST['nome'];
        $genero = $_POST['genero'];
        $data_nascimento = $_POST['data_nascimento'];
        $foto = $_FILES['foto'];

        // Validação de gênero
        if (!in_array($genero, [0, 1])) {
            echo "<script>alert('Gênero inválido.'); window.history.back();</script>";
            exit;
        }

        // Validação da data de nascimento
        $data_nascimento = DateTime::createFromFormat('Y-m-d', $data_nascimento);
        if (!$data_nascimento || $data_nascimento->format('Y-m-d') !== $_POST['data_nascimento']) {
            echo "<script>alert('Data de nascimento inválida.'); window.history.back();</script>";
            exit;
        }

        // Leitura do conteúdo da imagem como blob
        if ($foto['error'] === 0) {
            $foto_blob = file_get_contents($foto['tmp_name']);
        } else {
            echo "<script>alert('Erro ao carregar a imagem.'); window.history.back();</script>";
            exit;
        }

        // Insere o novo registo na base de dados
        $sql_insert = "INSERT INTO tab_utente (nome, genero, data_nascimento, foto, id_lar) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql_insert);
        $stmt->bind_param("ssssi", $nome, $genero, $data_nascimento->format('Y-m-d'), $foto_blob, $id_lar);

        if ($stmt->execute()) {
            echo "<script>alert('Utente criado com sucesso!'); window.location.href='gerir_utentes.php';</script>";
        } else {
            echo "<script>alert('Erro ao criar Utente.'); window.history.back();</script>";
        }
    }

    // Editar Utente
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['guardar'])) {
        $id_utente = $_POST['id_utente'];
        $nome = $_POST['nome'];
        $genero = $_POST['genero'];
        $data_nascimento = $_POST['data_nascimento'];
        $foto = $_FILES['foto'];

        // Validação de gênero
        if (!in_array($genero, [0, 1])) {
            echo "<script>alert('Gênero inválido.'); window.history.back();</script>";
            exit;
        }

        // Validação da data de nascimento
        $data_nascimento = DateTime::createFromFormat('Y-m-d', $data_nascimento);
        if (!$data_nascimento || $data_nascimento->format('Y-m-d') !== $_POST['data_nascimento']) {
            echo "<script>alert('Data de nascimento inválida.'); window.history.back();</script>";
            exit;
        }

        // Atualização com ou sem foto
        if ($foto['error'] === 0) {
            $foto_blob = file_get_contents($foto['tmp_name']);
            $sql_update = "UPDATE tab_utente SET nome = ?, genero = ?, data_nascimento = ?, foto = ?, id_lar = ? WHERE id_utente = ?";
            $stmt = $conn->prepare($sql_update);
            $stmt->bind_param("ssssii", $nome, $genero, $data_nascimento->format('Y-m-d'), $foto_blob, $id_lar, $id_utente);
        } else {
            $sql_update = "UPDATE tab_utente SET nome = ?, genero = ?, data_nascimento = ?, id_lar = ? WHERE id_utente = ?";
            $stmt = $conn->prepare($sql_update);
            $stmt->bind_param("sssii", $nome, $genero, $data_nascimento->format('Y-m-d'), $id_lar, $id_utente);
        }

        if ($stmt->execute()) {
            echo "<script>alert('Utente atualizado com sucesso!'); window.location.href='gerir_utentes.php';</script>";
        } else {
            echo "<script>alert('Erro ao atualizar Utente.'); window.history.back();</script>";
        }
    }

    // Remover Utente
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['remover'])) {
        $id_utente = $_POST['id_utente'];

        $sql_delete = "DELETE FROM tab_utente WHERE id_utente = ?";
        $stmt = $conn->prepare($sql_delete);
        $stmt->bind_param("i", $id_utente);

        if ($stmt->execute()) {
            echo "<script>alert('Utente removido com sucesso!'); window.location.href='gerir_utentes.php';</script>";
        } else {
            echo "<script>alert('Erro ao remover Utente.'); window.history.back();</script>";
        }
    }

    // Editar Utente
    if (isset($_GET['editar'])) {
        $edit_mode = true;
        $id_utente = $_GET['editar'];

        $sql = "SELECT id_utente, nome, genero, data_nascimento, foto FROM tab_utente WHERE id_utente = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_utente);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $edit_data = $result->fetch_assoc();
            $edit_data['foto'] = 'data:image/jpeg;base64,' . base64_encode($edit_data['foto']);
        } else {
            $edit_mode = false;
        }
    }

    // Ativar Modo de Criação
    if (isset($_GET['criar'])) {
        $create_mode = true;
    }

    // Lista de Utentes
    $sql = "SELECT u.id_utente, u.nome, u.genero, u.data_nascimento, u.foto, l.nome AS lar_nome FROM tab_utente u JOIN tab_lar l ON u.id_lar = l.id_lar WHERE u.id_lar = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_lar);
    $stmt->execute();
    $result = $stmt->get_result();

    if (isset($_GET['id_utente'])) {
        $id_utente = intval($_GET['id_utente']);
        
        $sql = "SELECT foto FROM tab_utente WHERE id_utente = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_utente);
        $stmt->execute();
        $stmt->bind_result($foto);
        $stmt->fetch();
    
        if ($foto) {
            header("Content-Type: image/jpeg"); // Supondo que as imagens sejam JPEG, altere se necessário
            echo $foto;
        } else {
            // Exibe uma imagem padrão ou mensagem de erro
            header("Content-Type: image/png");
            echo file_get_contents('default_image.png'); // Forneça uma imagem padrão no caminho correto
        }
        $stmt->close();
    }
?>


<!DOCTYPE html>
<html lang="pt-pt">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Gestão de Utentes</title>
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
            <?php if (isset($error_message)): ?>
                <p style="color: red;"><?php echo $error_message; ?></p>
            <?php endif; ?>

            <?php if ($edit_mode || $create_mode): ?>
                <div class="form-container">
                    <h3><?php echo $edit_mode ? "Editar Utente" : "Criar Novo Utente"; ?></h3>
                    <form method="POST" action="gerir_utentes.php" enctype="multipart/form-data">
                        <?php if ($edit_mode): ?>
                            <input type="hidden" name="id_utente" value="<?php echo htmlspecialchars($edit_data['id_utente']); ?>">
                        <?php endif; ?>
                        <label>Nome:</label>
                        <input type="text" name="nome" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['nome']) : ''; ?>" required>
                        <label>Gênero:</label>
                        <select name="genero" required>
                            <option value="1" <?php echo $edit_mode && $edit_data['genero'] == 1 ? 'selected' : ''; ?>>Homem</option>
                            <option value="0" <?php echo $edit_mode && $edit_data['genero'] == 0 ? 'selected' : ''; ?>>Mulher</option>
                        </select>
                        <label>Data de Nascimento:</label>
                        <input type="date" name="data_nascimento" value="<?php echo $edit_mode ? htmlspecialchars($edit_data['data_nascimento']) : ''; ?>" required>
                        <label>Foto Utente:</label>
                        <input type="file" name="foto" accept="image/*">
                        <?php if ($edit_mode && !empty($edit_data['foto'])): ?>
                            <img src="data:image/jpeg;base64,<?php echo base64_encode($edit_data['foto']); ?>" alt="Foto do Utente">
                        <?php endif; ?>
                        
                        <div class="button-group">
                            <button type="submit" name="<?php echo $edit_mode ? 'guardar' : 'criar'; ?>">Guardar</button>
                            <button type="button" onclick="window.location.href='gerir_utentes.php'">Voltar</button>
                            <?php if ($edit_mode): ?>
                                <button type="submit" name="remover" onclick="return confirm('Tem a certeza que deseja remover este utente?');">Remover</button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            <?php else: ?>

            <h3>Lista de Utentes</h3>
            <table>
                <thead>
                <tr>
                    <th>Nome</th>
                    <th>Gênero</th>
                    <th>Data Nascimento</th>
                    <th>Lar</th>
                    <th>Ações</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nome']); ?></td>
                        <td><?php echo $row['genero'] == 1 ? 'Homem' : 'Mulher'; ?></td>
                        <td><?php echo htmlspecialchars($row['data_nascimento']); ?></td>
                        <td><?php echo htmlspecialchars($row['lar_nome']); ?></td>
                        <td class="actions">
                            <a href="gerir_utentes.php?editar=<?php echo $row['id_utente']; ?>">Editar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <div class="buttons">
                <a href="gerir_utentes.php?criar">Criar Novo Utente</a>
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
