<?php
include("conexao.php");
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $artigo = $_POST['artigo'];
    $preco = $_POST['preco'];
    $stock = $_POST['stock'];
    $cod = $_POST['cod'];
    $imagem = $_POST['imagem'];

    $stmt = $conn->prepare("INSERT INTO artigos (artigo, preco, stock, imagem, cod) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdssi", $artigo, $preco, $stock, $imagem, $cod);
    $stmt->execute();

    header("Location: backend.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Inserir Artigo</title>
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
    <h2>Inserir Novo Artigo</h2>
    <form action="inserir_artigo.php" method="POST">
        <div class="mb-3">
            <label for="artigo" class="form-label">Nome do Artigo</label>
            <input type="text" class="form-control" name="artigo" id="artigo" required>
        </div>
        <div class="mb-3">
            <label for="preco" class="form-label">Preço</label>
            <input type="number" step="0.01" class="form-control" name="preco" id="preco" required>
        </div>
        
        </div>
         <div class="mb-3">
            <label for="cod" class="form-label">Quantos artigos tem em stock</label>
            <input type="number" class="form-control" name="stock" id="stock" required>
        </div>
        </div>
         <div class="mb-3">
            <label for="cod" class="form-label">Código do produto</label>
            <select class="form-control" name="cod" id="cod" required>
                 <option value="">Selecione um código</option>
                <option value="1">1 - Desktop</option>
                <option value="2">2 - Portátil</option>
                <option value="3">3 - Componentes</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="imagem" class="form-label">Nome do ficheiro da imagem</label>
            <input type="text" class="form-control" name="imagem" id="imagem" required>
        </div>
        <button type="submit" class="btn btn-success">Inserir</button>
        <a href="backend.php" class="btn btn-secondary">Voltar</a>
    </form>
</body>
</html>