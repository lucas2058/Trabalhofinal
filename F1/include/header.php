<?php
if(session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>rede social</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container">
    <nav class="topnav">
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="feed.php">Feed</a>
        <a href="perfil.php">Editar Perfil</a>
        <a href="logout.php">Trocar de Conta</a>
        <?php else: ?>
          <a href="index.php">Login</a>
          <a href="cadastro.php">Cadastro</a>
          <?php endif; ?>
        </nav>
        <div class="search">
          <form action="pesquisa.php" method="get">
            <input type="search" name="q" placeholder="Pesquisar">
          </form>
        </div>
  </div>
</header>
<main class="container">