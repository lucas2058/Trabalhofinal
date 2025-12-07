<?php
require 'db.php';
require 'functions.php';
session_start();

$uid = $_SESSION['user_id'] ?? null;
$q = $_GET['q'] ?? '';
$results = [];

if($q !== ''){
    $stmt = $pdo->prepare("SELECT id, nome, username, foto FROM usuarios 
        WHERE nome LIKE CONCAT('%', ?, '%') 
        OR username LIKE CONCAT('%', ?, '%') 
        ORDER BY nome");
    $stmt->execute([$q, $q]);
    $results = $stmt->fetchAll();
}

include 'include/header.php';
?>
<div class="card">
  <h3>Pesquisar</h3>

  <form method="get">
    <div class="form-row">
      <input class="input" name="q" placeholder="Nome ou username" value="<?php echo htmlspecialchars($q); ?>">
    </div>
    <div class="form-row"><button class="btn" type="submit">Pesquisar</button></div>
  </form>

  <?php if($results): foreach($results as $r): ?>
    <div style="display:flex;align-items:center;gap:10px;margin-top:8px">

      <?php if($r['foto']): ?>
        <img src="foto.php?id=<?php echo $r['id']; ?>" class="profile-pic">
      <?php else: ?>
        <img src="assets/boy.png" class="profile-pic">
      <?php endif; ?>

      <div style="flex:1">
        <strong><?php echo htmlspecialchars($r['nome']); ?></strong><br>
        <span class="small">@<?php echo htmlspecialchars($r['username']); ?></span>
      </div>

      <?php if($uid && $uid != $r['id']): 
        $s = $pdo->prepare('SELECT id FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?');
        $s->execute([$uid, $r['id']]);
        $f = $s->fetch();
      ?>

        <?php if($f): ?>
          <a class="btn" href="pesquisa.php?unfollow=<?php echo $r['id']; ?>&q=<?php echo urlencode($q); ?>">Seguindo</a>
        <?php else: ?>
          <a class="btn" href="pesquisa.php?follow=<?php echo $r['id']; ?>&q=<?php echo urlencode($q); ?>">Seguir</a>
        <?php endif; ?>

      <?php endif; ?>
    </div>
  <?php endforeach; endif; ?>


  <?php
    if(isset($_GET['follow']) && $uid){
        $to = (int)$_GET['follow'];
        $ins = $pdo->prepare('INSERT INTO seguidores (seguidor_id, seguido_id) VALUES (?, ?)');
        $ins->execute([$uid, $to]);
        header('Location: pesquisa.php?q=' . urlencode($_GET['q'] ?? ''));
        exit;
    }

    if(isset($_GET['unfollow']) && $uid){
        $to = (int)$_GET['unfollow'];
        $del = $pdo->prepare('DELETE FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?');
        $del->execute([$uid, $to]);
        header('Location: pesquisa.php?q=' . urlencode($_GET['q'] ?? ''));
        exit;
    }
  ?>

</div>
<?php include 'include/footer.php'; ?>
