<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$action=$_POST['action']??'';
 if($action==='generate'){
  $onlyMissing=($_POST['only_missing']??'1')==='1';$sql=$onlyMissing?'SELECT id FROM students WHERE pin_hash IS NULL':'SELECT id FROM students';
  $ids=$pdo->query($sql)->fetchAll(PDO::FETCH_COLUMN);$up=$pdo->prepare('UPDATE students SET pin_hash=?,pin_display=? WHERE id=?');
  foreach($ids as $id){$pin=(string)random_int(100000,999999);$up->execute([password_hash($pin,PASSWORD_DEFAULT),$pin,$id]);}
  flash('success',count($ids).' PIN dibuat. Unduh CSV untuk melihat PIN yang dibuat.'); 
 }
 redirect('/admin/pins.php');
}
if(isset($_GET['export'])){
 header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="pin_siswa.csv"');
 $out=fopen('php://output','w');fputcsv($out,['Nama Lengkap','Kelas','PIN']);$q=$pdo->query('SELECT full_name,class_name,pin_display FROM students ORDER BY class_name,full_name');while($r=$q->fetch())fputcsv($out,$r);fclose($out);exit;
}
$pageTitle='PIN Siswa';include __DIR__.'/../includes/header.php';include __DIR__.'/_nav.php';$count=(int)$pdo->query('SELECT COUNT(*) FROM students WHERE pin_hash IS NOT NULL')->fetchColumn();
?>
<h1 style="font-family:'Plus Jakarta Sans'">Pembuatan PIN Terpisah</h1><div class="notice">PIN dibuat dan dikelola terpisah dari import data siswa. Sesuai konfigurasi login saat ini, siswa masuk menggunakan Nama Lengkap + Kelas; PIN belum digunakan untuk autentikasi.</div>
<div class="grid two" style="margin-top:18px"><div class="card"><div class="muted">PIN sudah dibuat</div><div class="stat"><?= $count ?></div></div><div class="card"><div class="muted">Total siswa</div><div class="stat"><?= student_count($pdo) ?></div></div></div>
<div class="card" style="margin-top:18px"><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="generate"><div class="field"><label><input type="radio" name="only_missing" value="1" checked> Buat PIN hanya untuk siswa yang belum memiliki PIN</label><label><input type="radio" name="only_missing" value="0"> Buat ulang PIN seluruh siswa</label></div><button class="btn orange" onclick="return confirm('Buat PIN sesuai pilihan?')">Buat PIN Siswa</button></form><a class="btn blue" style="margin-top:12px" href="<?= BASE_URL ?>/admin/pins.php?export=1">Unduh PIN CSV</a></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
