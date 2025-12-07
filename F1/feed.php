<?php
require 'db.php';
require 'functions.php';
require_login();

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['conteudo'])) {
  $conteudo = trim($_POST['conteudo']);
  if ($conteudo !== '') {
    $stmt = $pdo->prepare('INSERT INTO posts (usuario_id, conteudo) VALUES (?, ?)');
    $stmt->execute([$uid, $conteudo]);
    header('Location: feed.php');
    exit;
  } else {
    $error = 'Campo de post não pode estar vazio.';
  }
}

if (isset($_GET['like']) && is_numeric($_GET['like'])) {
  $pid = (int) $_GET['like'];
  $pdo->prepare('UPDATE posts SET curtidas = curtidas + 1 WHERE id = ?')->execute([$pid]);
  header('Location: feed.php');
  exit;
}
if (isset($_GET['unlike']) && is_numeric($_GET['unlike'])) {
  $pid = (int) $_GET['unlike'];
  $pdo->prepare('UPDATE posts SET curtidas = GREATEST(curtidas - 1, 0) WHERE id = ?')->execute([$pid]);
  header('Location: feed.php');
  exit;
}

$stmt = $pdo->prepare("
    SELECT 
        p.id AS post_id, 
        p.conteudo, 
        p.curtidas, 
        p.data_criacao, 
        u.id AS usuario_id, 
        u.nome, 
        u.username,
        u.foto
    FROM posts p
    INNER JOIN usuarios u ON p.usuario_id = u.id
    WHERE p.usuario_id IN (
        SELECT seguido_id FROM seguidores WHERE seguidor_id = ?
        UNION
        SELECT ?
    )
    ORDER BY p.data_criacao DESC
");
$stmt->execute([$uid, $uid]);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

function foto_src_local($foto_field)
{
  if (empty($foto_field))
    return 'assets/boy.png';
  if (@getimagesizefromstring($foto_field) !== false) {
    $info = getimagesizefromstring($foto_field);
    $mime = $info['mime'] ?? 'image/jpeg';
    return 'data:' . $mime . ';base64,' . base64_encode($foto_field);
  }
  if (strpos($foto_field, 'uploads/') === 0 || strpos($foto_field, '/uploads/') === 0) {
    return $foto_field;
  }
  return 'uploads/' . ltrim($foto_field, '/\\');
}

include 'include/header.php';
?>
<div class="card">
  <h3>Publique aqui:</h3>
  <?php if (isset($error)): ?>
    <p class="small"><?php echo $error; ?></p><?php endif; ?>
  <form method="post">
    <div class="form-row"><textarea name="conteudo" class="input" rows="3" placeholder="Escreva algo..."></textarea>
    </div>
    <div class="form-row"><button class="btn" type="submit">Enviar</button></div>
  </form>
</div>

<?php foreach ($posts as $p): ?>
  <div class="card">
    <div style="display:flex;align-items:center;gap:10px">
      <img src="<?php echo htmlspecialchars(foto_src_local($p['foto'])); ?>" class="profile-pic" alt="">
      <div>
        <strong><?php echo htmlspecialchars($p['nome']); ?></strong><br>
        <span class="small">@<?php echo htmlspecialchars($p['username']); ?></span>
      </div>
    </div>
    <div class="post-content"><?php echo nl2br(htmlspecialchars($p['conteudo'])); ?></div>
    <div class="likes">
      <?php echo (int) $p['curtidas']; ?> Curtidas
      <a href="feed.php?like=<?php echo $p['post_id']; ?>" class="btn" style="margin-left:8px">Curtir</a>
      <a href="feed.php?unlike=<?php echo $p['post_id']; ?>" class="btn"
        style="background:#888;margin-left:6px">Descurtir</a>
    </div>
  </div>
<?php endforeach; ?>

<?php include 'include/footer.php'; ?>