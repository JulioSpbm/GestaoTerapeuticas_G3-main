<?php
session_start();

if (isset($_POST['id_utente'])) {
    $_SESSION['id_utente'] = $_POST['id_utente']; 
    echo "Session updated";  
}
?>