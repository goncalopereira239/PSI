<?php
session_start();
include("conexao.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $id_utilizador = $_SESSION['id_utilizador'];

    // Remover da base de dados
    $stmt = $conn->prepare("DELETE FROM carrinho WHERE id_artigo = ? AND id_utilizador = ?");
    $stmt->bind_param("ii", $id, $id_utilizador);
    $stmt->execute();
}

header("Location: ver_carrinho.php");
exit();
?>