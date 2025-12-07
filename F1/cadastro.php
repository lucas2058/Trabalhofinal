<?php
session_start();
require 'db.php';
require 'functions.php';
$errors = [];
$values = ['nome' => '', 'username' => '', 'email' => '', 'data_nascimento' => '', 'genero' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = sanitize($_POST['nome'] ?? '');
  $username = sanitize($_POST['username'] ?? '');
  $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
  $senha = $_POST['senha'] ?? '';
  $senha2 = $_POST['senha2'] ?? '';
  $data_nasc = $_POST['data_nascimento'] ?? '';
  $genero = $_POST['genero'] ?? '';

  $values = ['nome' => $nome, 'username' => $username, 'email' => $_POST['email'] ?? '', 'data_nascimento' => $data_nasc, 'genero' => $genero];

  if (!$nome)
    $errors[] = 'Nome completo é obrigatório.';
  if (!$username)
    $errors[] = 'Nome de usuário é obrigatório.';
  if (!$email)
    $errors[] = 'E-mail inválido.';
  if (!$senha || strlen($senha) < 6 || !preg_match('/[A-Z]/', $senha) || !preg_match('/\d/', $senha))
    $errors[] = 'Senha deve ter mínimo 6 caracteres, 1 letra maiúscula e 1 número.';
  if ($senha !== $senha2)
    $errors[] = 'Confirmação de senha diferente.';
  if (!$data_nasc || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_nasc))
    $errors[] = 'Data de nascimento inválida.';
  if (!in_array($genero, ['feminino', 'masculino', 'outro']))
    $errors[] = 'Gênero inválido.';

  if (empty($errors)) {
    $s = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? LIMIT 1');
    $s->execute([$email]);
    if ($s->fetch())
      $errors[] = 'E-mail já cadastrado.';
    $s = $pdo->prepare('SELECT id FROM usuarios WHERE username = ? LIMIT 1');
    $s->execute([$username]);
    if ($s->fetch())
      $errors[] = 'Nome de usuário já existe.';
  }

  if (empty($errors)) {
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO usuarios (nome, username, email, senha, data_nascimento, genero) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$nome, $username, $email, $hash, $data_nasc, $genero]);
    $uid = $pdo->lastInsertId();
    $_SESSION['user_id'] = $uid;
    header('Location: feed.php');
    exit;
  }
}
include 'include/header.php';
?>
<div class="card">
  <h2>Cadastro</h2>
  <?php if ($errors):
    foreach ($errors as $e): ?>
      <p class="small"><?php echo $e; ?></p>
    <?php endforeach; endif; ?>
  <form method="post" enctype="multipart/form-data">
    <div class="form-row"><input class="input" name="nome" placeholder="Nome completo"
        value="<?php echo htmlspecialchars($values['nome']); ?>"></div>
    <div class="form-row"><input class="input" name="username" placeholder="Usuário"
        value="<?php echo htmlspecialchars($values['username']); ?>"></div>
    <div class="form-row"><input class="input" name="email" type="email" placeholder="Email"
        value="<?php echo htmlspecialchars($values['email']); ?>"></div>
    <div class="form-row"><input class="input" name="senha" type="password" placeholder="Senha"></div>
    <div class="form-row"><input class="input" name="senha2" type="password" placeholder="Confirme a senha"></div>
    <div class="form-row"><label>Data de nascimento</label><input class="input" name="data_nascimento" type="date"
        value="<?php echo htmlspecialchars($values['data_nascimento']); ?>"></div>
    <div class="form-row">
      <select name="genero" class="input">
        <option value="">Seu Gênero</option>
        <option value="feminino" <?php echo ($values['genero'] == 'feminino') ? 'selected' : ''; ?>>Feminino</option>
        <option value="masculino" <?php echo ($values['genero'] == 'masculino') ? 'selected' : ''; ?>>Masculino</option>
        <option value="outro" <?php echo ($values['genero'] == 'outro') ? 'selected' : ''; ?>>Outro</option>
      </select>
    </div>
    <div class="form-row center"><button class="btn" type="submit">Cadastrar</button></div>
  </form>
</div>
<?php include 'include/footer.php'; ?>