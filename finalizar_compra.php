<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit();
}

$id_utilizador = $_SESSION['id_utilizador'];

// Buscar todos os itens do carrinho
$stmt = $conn->prepare("SELECT * FROM carrinho WHERE id_utilizador = ?");
$stmt->bind_param("i", $id_utilizador);
$stmt->execute();
$resultado = $stmt->get_result();
$carrinho = $resultado->fetch_all(MYSQLI_ASSOC);

// Verificar se há stock suficiente antes de finalizar
foreach ($carrinho as $item) {
    $stmt = $conn->prepare("SELECT stock FROM artigos WHERE id_artigo = ?");
    $stmt->bind_param("i", $item['id_artigo']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row['stock'] < $item['quantidade']) {
        // Stock insuficiente — redireciona com erro
        header("Location: ver_carrinho.php?erro=stock");
        exit();
    }
}

// Stock suficiente — atualiza o stock e limpa carrinho
foreach ($carrinho as $item) {
    // Retirar quantidade do stock
    $stmt = $conn->prepare("UPDATE artigos SET stock = stock - ? WHERE id_artigo = ?");
    $stmt->bind_param("ii", $item['quantidade'], $item['id_artigo']);
    $stmt->execute();

    // Remover item do carrinho
    $stmt = $conn->prepare("DELETE FROM carrinho WHERE id_artigo = ? AND id_utilizador = ?");
    $stmt->bind_param("ii", $item['id_artigo'], $id_utilizador);
    $stmt->execute();
}

header("Location: index.php?compra=1");
exit();
?>