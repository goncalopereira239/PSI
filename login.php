<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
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
<body>

<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <form>
        <a href="index.php" class="btn btn-outline-danger">Voltar</a>
      </form>
    </div>
  </div>
</nav>

<section class="vh-100 gradient-custom">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card bg-dark text-white">
          <div class="card-body p-5 text-center">
            <form action="valida_login.php" method="POST">
              <h2 class="fw-bold mb-2 text-uppercase">Login</h2>
              <p class="text-white-50 mb-4">Introduza o seu email e palavra-passe</p>
              <div class="form-outline form-white mb-4">
                <input type="email" name="email" class="form-control form-control-lg" required/>
                <label class="form-label">Email</label>
              </div>
              <div class="form-outline form-white mb-4">
                <input type="password" name="senha" class="form-control form-control-lg" required/>
                <label class="form-label">Password</label>
              </div>
              <button class="btn btn-outline-light btn-lg px-5" type="submit">Login</button>
              <br><br>
              Não tem conta? <a href="criar_conta.php" class="text-white-50">Criar uma nova conta</a>
            </form>
            <?php if (isset($_SESSION['erro'])) {
              echo "<p class='mt-3 text-danger'>" . $_SESSION['erro'] . "</p>";
              unset($_SESSION['erro']);
            } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>