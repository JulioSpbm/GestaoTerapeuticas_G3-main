<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Utentes</title>
    <link rel="stylesheet" href="../../css/style2.css">
    <link rel="icon" href="../../assets/imgs/favicon.ico" type="image/x-icon">
</head>
<body class="pag_inicial">
    <header class="header_pag_inic">
        <h1>Rodas & Bengalas SA</h1>
        <?php
        
        session_start();
        require_once '../db_connection.php'; 
        
        
        if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
            
            
            $id_lar = $_SESSION["id_lar"];

            
            $query = "SELECT nome 
                      FROM tab_lar 
                      WHERE id_lar = ?";

            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $id_lar);
            
            $stmt->execute();
            
            
            $stmt->bind_result($nome_lar);
            $stmt->fetch();
            
            echo "<p>" . $nome_lar . "!</p>";

            
            $stmt->close();
        }
        ?>
    </header>

    <nav class="menuInic">
        <a href="tecnico.php">Início</a>
        <a class="eu" href="#">Utentes</a>
        <a href="stock.php">Stock</a>
        <a href="../logout.php">Sair</a>
    </nav>
    
    <div class="container_destaques">
        
        <?php
        if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
            
            
            $id_lar = $_SESSION["id_lar"];

            
            $query = "SELECT nome 
                      FROM tab_lar 
                      WHERE id_lar = ?";

            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $id_lar);
           
            $stmt->execute();
            

            $stmt->bind_result($nome_lar);
            $stmt->fetch();

            echo "<h2>Utentes do lar: " . $nome_lar . "!</h2>";

            $stmt->close();
        } 

        echo'<div class="therapeutics">';
        
        $query = "SELECT `id_utente`, `nome`, `data_nascimento`, `id_lar`, `foto`, `genero` 
        FROM `tab_utente` 
        WHERE `id_lar` = ?"; 

        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id_lar); 
        $stmt->execute(); 

        $result = $stmt->get_result(); 

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="therapeutic-item" onclick="selectUtente(' . htmlspecialchars($row['id_utente']) . ')">';
                
                echo '<img src="data:image/jpeg;base64,' . base64_encode($row['foto']) . '" alt="Foto do Utente: ' . htmlspecialchars($row['nome']) . '">';
                
                echo '<h3>Utente: ' . htmlspecialchars($row['nome']) . '</h3>';
            
                // Converter a data de nascimento para um objeto DateTime
                $dataNascimento = new DateTime($row['data_nascimento']);
                $dataAtual = new DateTime();
                $idade = $dataAtual->diff($dataNascimento)->y;
            
                echo '<h4>Idade: ' . htmlspecialchars($idade) . ' anos</h4>'; // Exibir a idade calculada
            
                if ($row['genero'] == 0) {
                    echo '<p>Gênero: Mulher</p>';
                } else if ($row['genero'] == 1) {
                    echo '<p>Gênero: Homem</p>';
                }
            
                echo '</div>';
            }
        } else {
            echo "<h1>Nenhum utente encontrado.</h1>";
        }
        ?>

        </div>
    </div>

    <footer>
        <p>&copy; 2025 Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>

    <script>
    function selectUtente(idUtente) {
        window.location.href = `save_utente.php?id_utente=${idUtente}`;
    }
    </script>

</body>
</html>