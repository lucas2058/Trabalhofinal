<?php
require 'db.php';
require 'functions.php';
require_login();
$uid = $_SESSION['user_id'];
$msg = '';
$stmt = $pdo->prepare('SELECT id, nome, username, foto FROM usuarios WHERE id = ?');
$stmt->execute([$uid]);
$u = $stmt->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = sanitize($_POST['nome'] ?? '');
    $username = sanitize($_POST['username'] ?? '');
    if (!$nome || !$username) {
        $msg = 'Nome e username obrigatórios.';
    } else {
        $s = $pdo->prepare('SELECT id FROM usuarios WHERE username = ? AND id != ?');
        $s->execute([$username, $uid]);
        if ($s->fetch()) {
            $msg = 'Username já em uso.';
        } else {
            $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }
            $fotoParaSalvar = null;
            $removerArquivoAntigo = null;
            if (isset($_FILES['foto']) && !empty($_FILES['foto']['tmp_name'])) {
                if ($_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $tmp = $_FILES['foto']['tmp_name'];
                    $info = @getimagesize($tmp);
                    if ($info === false) {
                        $msg = 'Arquivo enviado não é uma imagem válida.';
                    } else {
                        $allowed = ['image/jpeg' => 'jpg', 'image/jpg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                        $mime = $info['mime'] ?? '';
                        if (!isset($allowed[$mime])) {
                            $msg = 'Tipo de imagem não permitido. Use JPG, PNG ou WEBP.';
                        } else {
                            $ext = $allowed[$mime];
                            $nomeArquivo = uniqid() . '.' . $ext;
                            $caminhoCompleto = $uploadDir . DIRECTORY_SEPARATOR . $nomeArquivo;
                            if (move_uploaded_file($tmp, $caminhoCompleto)) {
                                $fotoParaSalvar = $nomeArquivo;
                                if (!empty($u['foto'])) {
                                    $isBinary = @getimagesizefromstring($u['foto']);
                                    if ($isBinary === false) {
                                        $possivel = __DIR__ . DIRECTORY_SEPARATOR . ltrim($u['foto'], '/\\');
                                        if (file_exists($possivel) && is_file($possivel)) {
                                            $removerArquivoAntigo = $possivel;
                                        }
                                    }
                                }
                            } else {
                                $msg = 'Falha ao mover arquivo para a pasta uploads.';
                            }
                        }
                    }

                } else {
                    $msg = 'Erro no upload do arquivo (código: ' . $_FILES['foto']['error'] . ').';
                }
            }

            if ($msg === '') {
                if ($fotoParaSalvar) {
                    $stm = $pdo->prepare('UPDATE usuarios SET nome = ?, username = ?, foto = ? WHERE id = ?');
                    $stm->execute([$nome, $username, $fotoParaSalvar, $uid]);

                    if ($removerArquivoAntigo && file_exists($removerArquivoAntigo)) {
                        @unlink($removerArquivoAntigo);
                    }
                } else {
                    $stm = $pdo->prepare('UPDATE usuarios SET nome = ?, username = ? WHERE id = ?');
                    $stm->execute([$nome, $username, $uid]);
                }

                $stmt = $pdo->prepare('SELECT id, nome, username, foto FROM usuarios WHERE id = ?');
                $stmt->execute([$uid]);
                $u = $stmt->fetch();

                $msg = 'Dados atualizados.';
            }
        }
    }
}
function foto_src($foto_field)
{
    if (empty($foto_field)) {
        return 'assets/boy.png';
    }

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
    <h3>Editar Perfil</h3>
    <?php if ($msg): ?>
        <p class="small"><?php echo $msg; ?></p><?php endif; ?>
    <div style="display:flex;gap:12px;align-items:center">
        <div>
            <img src="<?php echo htmlspecialchars(foto_src($u['foto'])); ?>" class="profile-pic" alt="Foto de perfil">
        </div>
        <div>
            <strong><?php echo htmlspecialchars($u['nome']); ?></strong><br>
            <span class="small">@<?php echo htmlspecialchars($u['username']); ?></span>
        </div>
    </div>
    <form method="post" enctype="multipart/form-data" style="margin-top:12px">
        <div class="form-row"><input class="input" name="nome" value="<?php echo htmlspecialchars($u['nome']); ?>">
        </div>
        <div class="form-row"><input class="input" name="username"
                value="<?php echo htmlspecialchars($u['username']); ?>"></div>
        <div class="form-row"><label>Escolher Foto: </label>
        </div>
        <div class="form-row center"><input type="file" name="foto" accept="image/*">   <button class="btn" type="submit">Escolher</button></div>
    </form>
</div>
<?php include 'include/footer.php'; ?>