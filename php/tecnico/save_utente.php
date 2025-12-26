<?php
session_start();

if (isset($_GET['id_utente'])) {
 
    $_SESSION['id_utente'] = $_GET['id_utente'];
    header("Location: utente.php");
    exit();
} else {
    header("Location: utentes.php");
    exit();
}
?>