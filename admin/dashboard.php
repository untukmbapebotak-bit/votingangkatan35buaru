<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='import'){
 verify_csrf();
 try{
  if(empty($_FILES['file']['tmp_name'])) throw new RuntimeException('Pilih file terlebih dahulu.');
  $ext=strtolower(pathinfo($_FILES['file']['name'],PATHINFO_EXTENSION));$rows=[];
  if($ext==='csv'){
   $fh=fopen($_FILES['file']['tmp_name'],'r');if(!$fh)throw new RuntimeException('File tidak dapat dibaca.');
   while(($r=fgetcsv($fh,0,','))!==false)$rows[]=$r;fclose($fh);
  }elseif(in_array($ext,['xlsx','xls']) && file_exists(__DIR__.'/../vendor/autoload.php')){
   require_once __DIR__.'/../vendor/autoload.php';
   $spreadsheet=\PhpOffice\PhpSpreadsheet\IOFactory::load($_FILES['file']['tmp_name']);
   $rows=$spreadsheet->getActiveSheet()->toArray();
  }else throw new RuntimeException('Format tidak didukung. Untuk Excel, jalankan composer install. CSV dapat diimpor tanpa Composer.');
  if(count($rows)<2)throw new RuntimeException('File kosong atau hanya berisi header.');
  $headers=array_map(fn($x)=>normalize_name((string)$x),array_shift($rows));
  $ni=array_search('nama lengkap',$headers);$ci=array_search('kelas',$headers);
  if($ni===false||$ci===false)throw new RuntimeException('Header wajib: Nama Lengkap dan Kelas.');
  $pdo->beginTransaction();$stmt=$pdo->prepare('INSERT INTO students(full_name,class_name) VALUES(?,?) ON DUPLICATE KEY UPDATE full_name=VALUES(full_name)');
  $count=0;foreach($rows as $r){$n=trim((string)($r[$ni]??''));$c=trim((string)($r[$ci]??''));if($n!==''&&$c!==''){$stmt->execute([$n,$c]);$count++;}}
  $pdo->commit();flash('success',"$count baris peserta berhasil diproses.");
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('error',$e->getMessage());}
 redirect('/admin/dashboard.php');
}
$pageTitle='Dashboard Admin';include __DIR__.'/../includes/header.php';include __DIR__.'/_nav.php';
$total=student_count($pdo);$voted=voted_count($pdo);$open=setting($pdo,'voting_open','0')==='1';
?>
<h1 style="font-family:'Plus Jakarta Sans'">Dashboard Pemilihan</h1><p class="muted">Pantau jalannya voting dan kelola pemilihan nama angkatan.</p>
<div class="grid">
<div class="card"><div class="muted">Total peserta</div><div class="stat"><?= $total ?></div></div>
<div class="card"><div class="muted">Sudah memilih</div><div class="stat"><?= $voted ?></div></div>
<div class="card"><div class="muted">Partisipasi</div><div class="stat"><?= $total?round($voted/$total*100):0 ?>%</div></div>
</div>
<div class="card" style="margin-top:20px"><div class="toolbar"><div><h2>Status Voting</h2><span class="pill <?= $open?'':'closed' ?>"><?= $open?'DIBUKA':'DITUTUP' ?></span></div>
<form method="post" action="<?= BASE_URL ?>/admin/toggle_voting.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="open" value="<?= $open?'0':'1' ?>"><button class="btn <?= $open?'danger':'orange' ?>"><?= $open?'Tutup Voting':'Buka Voting' ?></button></form></div>
<div class="progress"><span style="width:<?= $total?min(100,$voted/$total*100):0 ?>%"></span></div><p class="muted small"><?= $voted ?> dari <?= $total ?> peserta telah memilih. Hasil hanya tersedia di akun admin.</p></div>
<div class="grid two" style="margin-top:20px">
<div class="card"><h3>Import Peserta</h3><p class="muted small">Opsional: import daftar peserta lebih awal. Jika tidak diimpor, identitas siswa akan dibuat otomatis saat mereka masuk ke portal.</p><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="import"><div class="field"><input type="file" name="file" accept=".xlsx,.xls,.csv" required></div><button class="btn blue">Import Data</button></form></div>
<div class="card"><h3>Alur cepat</h3><p class="muted">1. Tambahkan kandidat · 2. Buka voting · 3. Siswa isi nama dan kelas · 4. Pantau hasil.</p><h3>Keamanan</h3><p class="muted small">Nama + kelas yang sama hanya dapat mengirim satu suara. Tanpa daftar resmi atau PIN unik, sistem tidak dapat memastikan bahwa orang yang mengetik identitas benar-benar pemilik nama tersebut.</p></div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
