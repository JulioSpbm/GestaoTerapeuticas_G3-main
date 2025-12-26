<?php
session_start(); // Inicia a sessão
session_unset(); // Remove todas as variáveis de sessão
session_destroy(); // Destroi a sessão ativa
header("Location: pag_inicial/pag_inicial.php"); // Redireciona para o login
exit;
?>
