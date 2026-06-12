<?php
session_start();
include("conexao.php");

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM utilizadores WHERE email = ? AND passe = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $senha);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $row = $resultado->fetch_assoc();
    $_SESSION['logado'] = true;
    $_SESSION['nome'] = $row['nome'];
	$_SESSION['email'] = $row['email'];
    $_SESSION['type_user'] = $row['type_user'];
    $_SESSION['id_utilizador'] = $row['id_utilizador'];
   
    header("Location: index.php");
} else {
    $_SESSION['erro'] = "Credenciais inválidas.";
    header("Location: login.php");
}
?>