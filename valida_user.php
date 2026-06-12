<?php
session_start();
include("conexao.php");

$email = $_POST['email'];
$nome=$_POST['nome'];
$senha = $_POST['senha'];

$sql = "INSERT INTO utilizadores (nome, passe, email) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nome, $senha, $email);
$stmt->execute();
$resultado = $stmt->get_result();
if ($stmt->affected_rows > 0) {
echo "Utilizador criado com sucesso!";   

    header("Location: login.php");
} else {
    $_SESSION['erro_registo'] = "Credenciais inválidas.";
    header("Location: criar_conta.php");
}
?>