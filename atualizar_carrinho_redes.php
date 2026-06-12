<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['id_produto'], $_POST['quantidade'])) {
    $id = intval($_POST['id_produto']);
    $quantidade = intval($_POST['quantidade']);
    $id_utilizador = $_SESSION['id_utilizador'];
    $stock = $row['stock'];

    // Busca o preço do artigo
    $result = $conn->query("SELECT * FROM artigos WHERE id_artigo = $id");
    $row = $result->fetch_assoc();
    $preco = $row['preco'];

<<<<<<< HEAD
    $result1 = $conn->query("SELECT stock FROM artigos WHERE id_artigo = $id");
   $row = $result1->fetch_assoc();
=======
    $result = $conn->query("SELECT stock FROM artigos WHERE id_artigo = $id");
   $row = $result->fetch_assoc();
>>>>>>> 8c48ea3adf47fe880330beeed5b358c8d74c6e91
    if ($quantidade > $row['stock']) {
         header("Location: ver_carrinho.php?erro=stock");
         exit();
    }

    // Calcula o novo total
    $totalidade = $preco * $quantidade;

    // Atualiza na base de dados
    $stmt = $conn->prepare("UPDATE carrinho SET quantidade=?, totalidade=? WHERE id_artigo=? AND id_utilizador=?");
    $stmt->bind_param("iiii", $quantidade, $totalidade, $id, $id_utilizador);
    $stmt->execute();

   
}

header("Location: ver_carrinho.php");
exit();
?>