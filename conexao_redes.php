<?php
<<<<<<< HEAD
=======
 

>>>>>>> 8c48ea3adf47fe880330beeed5b358c8d74c6e91
$host = "localhost";
$usuario = "root";
$senha = "";
$base_dados = "projeto_psi";

$conn = new mysqli($host, $usuario, $senha, $base_dados);
if ($conn->connect_error) {
    die("Erro na ligação: " . $conn->connect_error);
}

?>