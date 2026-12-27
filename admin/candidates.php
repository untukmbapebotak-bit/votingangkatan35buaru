<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$action=$_POST['action']??'';
 if($action==='add'){$n=trim((string)($_POST['name']??''));$d=trim((string)($_POST['description']??''));if($n){$q=$pdo->prepare('INSERT INTO candidates(name,description) VALUES(?,?)');$q->execute([$n,$d]);flash('success','Kandidat ditambahkan.');}else flash('error','Nama kandidat wajib diisi.');}
 if($action==='toggle'){$q=$pdo->prepare('UPDATE candidates SET is_active=1-is_active WHERE id=?');$q->execute([(int)$_POST['id']]);}
 redirect('/admin/candidates.php');}
$pageTitle='Kandidat';include __DIR__.'/../includes/header.php';include __DIR__.'/_nav.php';$items=$pdo->query('SELECT * FROM candidates ORDER BY sort_order,id')->fetchAll();
?>
<h1 style="font-family:'Plus Jakarta Sans'">Kandidat Nama Angkatan</h1>
<div class="card"><h3>Tambah Kandidat</h3><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add"><div class="field"><label>Nama Kandidat</label><input name="name" required placeholder="Contoh: Nawasena"></div><div class="field"><label>Filosofi / Deskripsi</label><textarea name="description" rows="3" placeholder="Makna dan filosofi nama..."></textarea></div><button class="btn">Tambah Kandidat</button></form></div>
<h2 class="section-title">Daftar Kandidat</h2><div class="grid">
<?php foreach($items as $i=>$c): ?><div class="card"><div class="number"><?= $i+1 ?></div><h3 style="margin-top:14px"><?= e($c['name']) ?></h3><p class="muted"><?= nl2br(e($c['description'])) ?></p><div class="toolbar"><span class="pill <?= $c['is_active']?'':'closed' ?>"><?= $c['is_active']?'Aktif':'Nonaktif' ?></span><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn soft">Ubah Status</button></form></div></div><?php endforeach; ?>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
