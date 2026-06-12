<?php
include("conexao.php");
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: backend.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $artigo = $_POST['artigo'];
    $preco = $_POST['preco'];
    $stock = $_POST['stock'];
    $imagem = $_POST['imagem'];
    $cod = $_POST['cod'];

    $stmt = $conn->prepare("UPDATE artigos SET artigo=?, preco=?, cod=?, stock=?, imagem=? WHERE id_artigo=?");
    $stmt->bind_param("sdissi", $artigo, $preco, $cod, $stock, $imagem, $id);
    $stmt->execute();

    header("Location: backend.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM artigos WHERE id_artigo=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$artigo = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Editar Artigo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
  body {
    background-color: #f0f2f5;
  }

  .card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: transform 0.2s;
  }

  .card:hover {
    transform: scale(1.03);
  }

  .card-img-top {
    height: 200px;
    object-fit: contain;
    padding: 10px;
    background-color: #fff;
    border-radius: 12px 12px 0 0;
  }

  .navbar {
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  }

  h1 {
    color: #333;
    font-weight: 600;
  }
</style>
</head>
<body class="container mt-5">
    <h2>Editar Artigo</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nome do Artigo</label>
            <input type="text" class="form-control" name="artigo" value="<?= $artigo['artigo'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Preço</label>
            <input type="number" step="0.01" class="form-control" name="preco" value="<?= $artigo['preco'] ?>" required>
        </div>
         </div>
         <div class="mb-3">
            <label for="cod" class="form-label">Código do produto</label>
            <select class="form-control" name="cod" id="cod" required>
                <option value="">Selecione um código</option>
                <option value="1" <?= $artigo['cod'] == '1' ? 'selected' : '' ?>>1 - Desktop</option>
                <option value="2" <?= $artigo['cod'] == '2' ? 'selected' : '' ?>>2 - Portátil</option>
                <option value="3" <?= $artigo['cod'] == '3' ? 'selected' : '' ?>>3 - Componentes</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="cod" class="form-label">Quantos artigos tem em stock</label>
            <input type="number" class="form-control" name="stock" value="<?= $artigo['stock'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Imagem</label>
            <input type="text" class="form-control" name="imagem" value="<?= $artigo['imagem'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="backend.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
