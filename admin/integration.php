<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$url=trim((string)($_POST['gas_url']??''));if($url!==''&&!filter_var($url,FILTER_VALIDATE_URL)){flash('error','URL Apps Script tidak valid.');redirect('/admin/integration.php');}set_setting($pdo,'gas_url',$url);flash('success','Pengaturan integrasi disimpan.');redirect('/admin/integration.php');}
if(isset($_GET['send'])){
 $url=setting($pdo,'gas_url');if(!$url){flash('error','Isi URL Apps Script terlebih dahulu.');redirect('/admin/integration.php');}
 $candidates=$pdo->query('SELECT c.name,COUNT(v.id) votes FROM candidates c LEFT JOIN votes v ON v.candidate_id=c.id GROUP BY c.id ORDER BY votes DESC')->fetchAll();
 $payload=json_encode(['secret'=>GOOGLE_SCRIPT_SECRET,'sent_at'=>date(DATE_ATOM),'total_voters'=>student_count($pdo),'total_votes'=>voted_count($pdo),'candidates'=>$candidates],JSON_UNESCAPED_UNICODE);
 $ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$payload,CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>20, CURLOPT_FOLLOWLOCATION=>true]);$response=curl_exec($ch);$err=curl_error($ch);$code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
 if($response!==false&&$code>=200&&$code<300)flash('success','Permintaan sinkronisasi terkirim. Respons: '.substr((string)$response,0,220));else flash('error','Gagal mengirim data. '.($err?:'HTTP '.$code));
 redirect('/admin/integration.php');
}
$pageTitle='Integrasi Google Sheets';include __DIR__.'/../includes/header.php';include __DIR__.'/_nav.php';$url=setting($pdo,'gas_url');
?>
<h1 style="font-family:'Plus Jakarta Sans'">Integrasi Google Apps Script</h1><div class="card"><p class="muted">Masukkan URL Web App Apps Script yang sudah di-deploy. Data yang dikirim adalah rekap kandidat, jumlah suara, total siswa, dan total suara. Tidak mengirim identitas pemilih.</p><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label>Apps Script Web App URL</label><input name="gas_url" value="<?= e($url) ?>" placeholder="https://script.google.com/macros/s/.../exec"></div><button class="btn">Simpan URL</button></form><a class="btn orange" style="margin-top:14px" href="<?= BASE_URL ?>/admin/integration.php?send=1" onclick="return confirm('Kirim rekap voting ke Google Sheets sekarang?')">Kirim Rekap ke Google Sheets</a></div>
<div class="notice" style="margin-top:18px">Pastikan `GOOGLE_SCRIPT_SECRET` di `config/app.php` sama dengan `SHARED_SECRET` pada Apps Script. Aktifkan ekstensi PHP cURL di XAMPP jika belum aktif.</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
