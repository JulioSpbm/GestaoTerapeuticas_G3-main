<?php
require_once 'db_connection.php'; // Inclui a conexão ao banco de dados

session_start();

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $senha = trim($_POST["senha"]);

    // Validação básica
    if (empty($email) || empty($senha)) {
        $error_message = "Por favor, preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Formato de email inválido.";
    } else {
        // Consulta ao banco de dados
        $query = "SELECT u.id_utilizador, u.nome, u.senha, t.nome AS tipo, u.id_lar 
                  FROM tab_utilizador u 
                  JOIN tab_tipo_utilizador t 
                  ON u.id_tipo_utilizador = t.id_tipo_utilizador 
                  WHERE u.email = ?";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // Verificar a senha com password_verify()
            if (password_verify($senha, $user['senha'])) {
                // Armazenar informações do utilizador na sessão
                $_SESSION["id_utilizador"] = $user["id_utilizador"];
                $_SESSION["nome"] = $user["nome"];
                $_SESSION["tipo"] = $user["tipo"];
                $_SESSION["id_lar"] = $user["id_lar"];  // Armazenando o id_lar na sessão
                $_SESSION["logged_in"] = true; // Variável de controle para sessão ativa

                // Redirecionar para a página correta com base no tipo de utilizador
                switch ($user["tipo"]) {
                    case "Administrador Geral":
                        header("Location: admin_geral/admin_geral.php");
                        break;
                    case "Administrador de Lar":
                        header("Location: admin_lar/admin_lar.php");
                        break;
                    case "Técnico":
                        header("Location: tecnico/tecnico.php");
                        break;
                    default:
                        $error_message = "Tipo de utilizador desconhecido.";
                }
            } else {
                $error_message = "Email ou senha incorretos.";
            }
        } else {
            $error_message = "Email ou senha incorretos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../assets/imgs/favicon.ico"  type="image/x-icon">
</head>
<body class="login-body">
    <div class="login">
        <div class="login-form">
            <h1>Login</h1>
            <?php if (isset($error_message)): ?>
                <p class="error"><?php echo $error_message; ?></p>
            <?php endif; ?>
            <form method="POST" action="">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="senha" placeholder="Senha" required>
                <button type="submit">Entrar</button>
            </form>
            <a class="back-button" href="pag_inicial/pag_inicial.php">Voltar para a página inicial</a>
        </div>
    </div>
</body>
</html>