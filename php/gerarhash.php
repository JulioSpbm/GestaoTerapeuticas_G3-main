<?php
$senha = 'tecnico123'; // Substitua pela senha que deseja criptografar
$senha_hash = password_hash($senha, PASSWORD_BCRYPT);

echo "Senha original: $senha<br>";
echo "Hash gerado: $senha_hash<br>";
?>