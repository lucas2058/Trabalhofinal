<?php
session_start();
require 'db.php';
require 'functions.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
  $senha = $_POST['senha'] ?? '';
  if (!$email || !$senha) {
    $err = 'Preencha e-mail e senha.';
  } else {
    $stmt = $pdo->prepare('SELECT id, senha FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if ($u && password_verify($senha, $u['senha'])) {
      $_SESSION['user_id'] = $u['id'];
      header('Location: feed.php');
      exit;
    } else {
      $err = 'E-mail ou senha inválidos.';
    }
  }
}
include 'include/header.php';
?>
<div class="card">
  <h2 class="center">Login</h2>
  <?php if ($err): ?>
    <p class="small"><?php echo $err; ?></p><?php endif; ?>
  <form method="post">
    <div class="form-row"><input class="input" type="email" name="email" placeholder="Email"
        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"></div>
    <div class="form-row"><input class="input" type="password" name="senha" placeholder="Senha"></div>
    <div class="form-row center"><button class="btn" type="submit">Entrar</button></div>
  </form>
</div>
<?php include 'include/footer.php'; ?>