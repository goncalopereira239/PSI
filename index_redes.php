<?php
session_start();
include("conexao.php");

if (isset($_POST['id_artigo'])) {
    $id = $_POST['id_artigo'];
    $conn->query("UPDATE artigos SET stock = stock - 1 WHERE id_artigo = $id AND stock > 0");
}

<<<<<<< HEAD
$monitores = [
    ['id_artigo' => 1, 'artigo' => 'Monitor Samsung 24"', 'preco' => 199.99, 'stock' => 5, 'imagem' => 'samsung24.jpg'],
    ['id_artigo' => 2, 'artigo' => 'Monitor LG 27"',      'preco' => 299.99, 'stock' => 3, 'imagem' => 'lg27.jpg'],
    ['id_artigo' => 3, 'artigo' => 'Monitor Asus 32"',    'preco' => 499.99, 'stock' => 10, 'imagem' => 'asus32.jpg'],
];

=======
>>>>>>> 8c48ea3adf47fe880330beeed5b358c8d74c6e91
$result = $conn->query("SELECT * FROM artigos ORDER BY id_artigo DESC");
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
<<<<<<< HEAD
  <title>Projeto Redes</title>
=======
  <title>Projeto PSI</title>
>>>>>>> 8c48ea3adf47fe880330beeed5b358c8d74c6e91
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
    height: 300px;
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
                     <a class="nav-link active" href="index.php">Início</a>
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
                        <a class="nav-link" href="backend.php">Gerir Artigos</a>
                      </li>
                  <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                <li class="nav-item">
                  <?php if (isset($_SESSION['logado'])) : ?>
                    <a class="nav-link" href="logout.php">Sair</a>
                  <?php endif; ?>
                </li>
                <?php if (!isset($_SESSION['logado'])) : ?>
                  <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                  </li>
                  <?php endif; ?>
                </ul>
              </div>
            </div>
          </nav>
  <h1>Artigos Disponíveis</h1>
  <br>
  <div class="row">
    <?php while ($row = $result->fetch_assoc()) : ?>
      <div class="col-md-3">
        
        <div class="card mb-3">
          <img src="imagens/<?= htmlspecialchars($row['imagem']) ?>" class="card-img-top" alt="Imagem">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($row['artigo']) ?></h5>
            <?php if ($row['stock'] > 0) : ?>
              <h5 class="card-title text-success">Stock Disponível</h5>
            <?php else : ?>
              <h5 class="card-title text-danger">Stock Indisponível</h5>
            <?php endif; ?>
            <p class="card-text"><strong>Preço:</strong> €<?= number_format($row['preco'], 2, ',', '.') ?></p>
            <form method="POST" action="adicionar_carrinho.php">
              <input type="hidden" name="id_produto" value="<?= $row['id_artigo'] ?>">
              <button type="submit" class="btn btn-primary w-100" <?= ($row['stock'] <= 0) ? 'disabled' : '' ?>>Adicionar ao carrinho</button>
            </form>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
<<<<<<< HEAD
    <?php foreach ($monitores as $row) : ?>
  <div class="col-md-3">
    <div class="card mb-3">
      <img src="imagens/<?= htmlspecialchars($row['imagem']) ?>" class="card-img-top" alt="Imagem">
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($row['artigo']) ?></h5>
        <?php if ($row['stock'] > 0) : ?>
          <h5 class="card-title text-success">Stock Disponível</h5>
        <?php else : ?>
          <h5 class="card-title text-danger">Stock Indisponível</h5>
        <?php endif; ?>
        <p class="card-text"><strong>Preço:</strong> €<?= number_format($row['preco'], 2, ',', '.') ?></p>
          <input type="hidden" name="id_artigo" value="<?= $row['id_artigo'] ?>">
          <button type="submit" class="btn btn-primary w-100" <?= ($row['stock'] <= 0) ? 'disabled' : '' ?> onclick="alert('Encomenda realizada com sucesso')" >Encomendar</button>
      </div>
    </div>
  </div>
<?php endforeach; ?>
  </div>
  
=======
  </div>
>>>>>>> 8c48ea3adf47fe880330beeed5b358c8d74c6e91
</body>
</html>