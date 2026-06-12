<?php
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['type_user'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include("conexao.php");
$result = $conn->query("SELECT * FROM artigos ORDER BY id_artigo DESC");
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Gestão de Artigos</title>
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
<body class="container mt-4">
<nav class="navbar navbar-expand-lg bg-dark navbar-dark" style="margin-bottom: 20px;">
            <div class="container-fluid">
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                  <li class="nav-item">
                     <a class="nav-link" href="index.php">Início</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="desktop.php">PCs Desktop</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="portatil.php">PCs portáteis</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="componentes.php">Componentes</a>
                  </li>
                  <li class="nav-item">
<<<<<<< HEAD
                    <a class="nav-link" href="monitores.php">Monitores</a>
                  </li>
                  <li class="nav-item">
=======
>>>>>>> 8c48ea3adf47fe880330beeed5b358c8d74c6e91
                  <?php if (isset($_SESSION['logado'])) : ?>
                     <a class="nav-link" href="ver_carrinho.php">Carrinho</a>
                  <?php endif; ?>
                  </li>
                  <?php if (isset($_SESSION['logado']) && $_SESSION['type_user'] === 'admin') : ?>
                      <li class="nav-item">
                        <a class="nav-link active" href="backend.php">Gerir Artigos</a>
                      </li>
                  <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                <li class="nav-item">
                  <?php if (isset($_SESSION['logado'])) : ?>
                    <a class="nav-link" href="logout.php">Sair</a>
                  <?php endif; ?>
                </li>
                </ul>
              </div>
            </div>
          </nav>
  <h1>Gestão de Artigos</h1>
  <br>
  <p>Bem-vindo(a), <?= $_SESSION['nome'] ?>!</p>
  <a href="inserir_artigo.php" class="btn btn-success mb-3">Novo Artigo</a>
  <table class="table table-striped">
    <tr><th>Artigo</th><th>Preço</th><th>Tipo de Artigo</th><th>Stock</th><th>Imagem</th><th>Ações</th></tr>
    <?php while ($row = $result->fetch_assoc()) : ?>
      <tr>
        <td><?= htmlspecialchars($row['artigo']) ?></td>
        <td>€<?= number_format($row['preco'], 2, ',', '.') ?></td>
        <td><?= htmlspecialchars($row['cod']) ?></td>
        <td><?= htmlspecialchars($row['stock']) ?></td>
        <td><img src="imagens/<?= htmlspecialchars($row['imagem']) ?>" width="60"></td>
        <td>
          <a href="editar_artigo.php?id=<?= $row['id_artigo'] ?>" class="btn btn-warning btn-sm">Editar</a>
          <a href="eliminar_artigo.php?id=<?= $row['id_artigo'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>