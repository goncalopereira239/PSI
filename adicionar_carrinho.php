<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['id_produto'])) {

    $id = intval($_POST['id_produto']);
    $id_utilizador = $_SESSION['id_utilizador'];

    // Busca o preço do artigo
    $result = $conn->query("SELECT * FROM artigos WHERE id_artigo = $id");
    $row = $result->fetch_assoc();
    $preco = floatval($row['preco']);

    // Verifica se o artigo já existe no carrinho
    $stmt = $conn->prepare("SELECT * FROM carrinho WHERE id_artigo = ? AND id_utilizador = ?");
    $stmt->bind_param("ii", $id, $id_utilizador);
    $stmt->execute();
    $result1 = $stmt->get_result();

    if ($result1->num_rows > 0) {
        // Atualiza a quantidade
        $row1 = $result1->fetch_assoc();
        $quantidade = $row1['quantidade'] + 1;
        $totalidade = $preco * $quantidade;

        $stmt = $conn->prepare("UPDATE carrinho SET quantidade=?, totalidade=? WHERE id_artigo=? AND id_utilizador=?");
        $stmt->bind_param("idii", $quantidade, $totalidade, $id, $id_utilizador);
        $stmt->execute();
    } else {
        // Insere um novo artigo no carrinho
        $quantidade = 1;
        $totalidade = $preco * $quantidade;

        $stmt = $conn->prepare("INSERT INTO carrinho (id_utilizador, id_artigo, quantidade, totalidade) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $id_utilizador, $id, $quantidade, $totalidade);
        $stmt->execute();
    }

    $origem = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    header("Location: " . $origem);
    exit();
}
?>