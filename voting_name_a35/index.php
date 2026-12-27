<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Portal Masuk';
$open = setting($pdo, 'voting_open', '0') === '1';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
 <div class="eyebrow">Satu suara · Satu identitas · Satu angkatan</div>
 <h1>Nama angkatan kita, ditentukan bersama.</h1>
 <p>Selamat datang di portal pemilihan nama angkatan A'35. Kenali pilihan yang tersedia, pahami maknanya, lalu berikan suaramu.</p>
 <a class="btn orange" href="#masuk">Masuk ke Portal <span>→</span></a>
</section>
<div class="grid" style="margin-top:22px">
 <div class="card"><div class="muted">Status pemilihan</div><div class="stat" style="font-size:24px"><?= $open ? 'Dibuka' : 'Ditutup' ?></div><p class="muted small">Status diperbarui oleh admin.</p></div>
 <div class="card"><div class="muted">Sudah terdaftar</div><div class="stat"><?= student_count($pdo) ?></div><p class="muted small">Identitas yang sudah masuk ke portal.</p></div>
 <div class="card"><div class="muted">Pilihan nama</div><div class="stat"><?= (int)$pdo->query('SELECT COUNT(*) FROM candidates WHERE is_active=1')->fetchColumn() ?></div><p class="muted small">Kandidat nama angkatan aktif.</p></div>
</div>
<section id="masuk" class="card form-card">
 <h2>Portal Masuk Siswa</h2><p class="muted">Isi nama lengkap dan kelasmu. Tidak perlu daftar atau import data terlebih dahulu.</p>
 <form method="post" action="<?= BASE_URL ?>/student_login.php">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <div class="field"><label>Nama Lengkap</label><input name="full_name" required maxlength="150" placeholder="Contoh: Ahmad Fulan"></div>
  <div class="field"><label>Kelas</label><input name="class_name" required maxlength="80" placeholder="Contoh: XII DKV 1"></div>
  <button class="btn full" type="submit">Masuk dan Lanjutkan</button>
 </form>
 <p class="small muted" style="margin-top:16px">Admin? <a href="<?= BASE_URL ?>/admin/login.php" style="color:var(--purple);font-weight:800">Masuk di sini</a>.</p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
