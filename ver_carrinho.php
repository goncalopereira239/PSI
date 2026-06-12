  <?php
  session_start();
  include("conexao.php");

  if (!isset($_SESSION['logado'])) {
      header("Location: login.php");
      exit();
  }

  // Buscar o carrinho da base de dados
  $id_utilizador = $_SESSION['id_utilizador'];
  $resultado = $conn->query("SELECT * FROM carrinho WHERE id_utilizador = $id_utilizador");
  $carrinho = [];
  while ($row = $resultado->fetch_assoc()) {
    $carrinho[$row['id_artigo']] = $row['quantidade'];
  }

  $total = 0;
  ?>

  <!DOCTYPE html>
  <html lang="pt">
  <head>
    <meta charset="UTF-8">
    <title>Carrinho</title>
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
                    <a class="nav-link" href="monitores.php">Monitores</a>
                  </li>
                  <?php if (!isset($_SESSION['logado'])) : ?>
                  <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                  </li>
                  <?php endif; ?>
                  <li class="nav-item">
                  <?php if (isset($_SESSION['logado'])) : ?>
                     <a class="nav-link active" href="ver_carrinho.php">Carrinho</a>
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
                </ul>
              </div>
            </div>
          </nav>
    <h1>O Meu Carrinho</h1>
    <br>
    <?php if (empty($carrinho)) : ?>
        <p> Bem-vindo(a) <?= $_SESSION['nome'] ?>! O seu carrinho está vazio.</p>
    <?php else : ?>

    <p>Bem-vindo(a), <?= $_SESSION['nome'] ?>!</p>
    
    <table class="table table-striped">
      <tr>
          <th>Produto</th>
          <th>Preço</th>
          <th>Imagem</th>
          <th>Quantidade</th>
          <th>Subtotal</th>
          <th>Ações</th>
      </tr>
      
  <?php
  foreach ($carrinho as $id_produto => $quantidade) {

    $sql = "SELECT * FROM artigos WHERE id_artigo = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_produto);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
      
      $row = $resultado->fetch_assoc();

      $subtotal = $row['preco'] * $quantidade;
      $total += $subtotal;
  ?>
        <tr>
          <td><?= htmlspecialchars($row['artigo']) ?></td>
          <td>€<?= number_format($row['preco'], 2, ',', '.') ?></td>
          <td><img src="imagens/<?= htmlspecialchars($row['imagem']) ?>" width="60"></td>

          <td>
            <form method="post" action="atualizar_carrinho.php">
              <input type="hidden" name="id_produto" value="<?= $id_produto ?>">
              <input type="number" name="quantidade" value="<?= $quantidade ?>" min="1">
              <button type="submit" class="btn btn-primary btn-sm">Atualizar</button>
          </form>
          </td>
  <td><?= number_format($subtotal, 2) ?> €</td>
      <td>
          <a class="btn btn-danger btn-sm" href="remover_carrinho.php?id=<?= $id_produto ?>">Remover</a>
      </td>

        </tr>
  <?php } ?>

    
    </table>
  
    <tr>
    <td colspan="4"><strong>Total</strong></td>
    <td colspan="2"><strong><?= number_format($total, 2, ',', '.') ?> €</strong></td>
</tr>

</table>

<!-- Botão finalizar compra -->
<form method="post" action="finalizar_compra.php">
    <button type="submit" class="btn btn-success mt-3">Finalizar Compra</button>
</form>
<?php endif; ?>
<br>
<?php if (isset($_GET['erro']) && $_GET['erro'] === 'stock') : ?>
    <div class="alert alert-danger">Stock insuficiente para um ou mais produtos.</div>
<?php endif; ?>
  </body>
  </html>
