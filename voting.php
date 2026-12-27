<?php
require_once __DIR__ . '/includes/functions.php';
if (empty($_SESSION['student_id'])) redirect('/index.php#masuk');
$pageTitle = 'Pemilihan Nama Angkatan';
$sid = (int)$_SESSION['student_id'];
$q = $pdo->prepare('SELECT id FROM votes WHERE student_id=?'); $q->execute([$sid]); $already = (bool)$q->fetchColumn();
$open = setting($pdo,'voting_open','0') === '1';
$candidates = $pdo->query('SELECT * FROM candidates WHERE is_active=1 ORDER BY sort_order,id')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="toolbar"><div><div class="eyebrow" style="color:var(--purple)">Portal Pemilihan</div><h1 style="font-family:'Plus Jakarta Sans';margin:6px 0">Halo, <?= e($_SESSION['student_name'] ?? 'Pemilih') ?>!</h1><div class="muted">Pilih nama yang menurutmu paling mewakili angkatan kita.</div></div><a class="btn soft" href="<?= BASE_URL ?>/student_logout.php">Keluar</a></div>
<?php if ($already): ?>
<div class="card"><h2>Suaramu sudah tercatat!</h2><p class="muted">Terima kasih telah berpartisipasi. Kamu hanya dapat memberikan satu suara. Hasil pemilihan akan diumumkan oleh admin.</p></div>
<?php elseif (!$open): ?>
<div class="notice">Pemungutan suara saat ini belum dibuka atau sudah ditutup oleh admin.</div>
<?php else: ?>
<form method="post" action="<?= BASE_URL ?>/cast_vote.php" id="voteForm">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="grid">
<?php foreach ($candidates as $i=>$c): ?>
<label class="card candidate" style="cursor:pointer">
 <input type="radio" name="candidate_id" value="<?= (int)$c['id'] ?>" required style="accent-color:var(--purple);width:18px;height:18px">
 <div class="number"><?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></div>
 <h3><?= e($c['name']) ?></h3><p><?= nl2br(e($c['description'])) ?></p>
 <span class="small muted">Pilih nama ini</span>
</label>
<?php endforeach; ?>
</div>
<?php if (!$candidates): ?><div class="notice">Belum ada kandidat yang tersedia. Hubungi admin.</div><?php else: ?>
<div class="card" style="margin-top:20px"><p><b>Pastikan pilihanmu sudah benar.</b> Suara yang dikirim tidak dapat diubah.</p><button class="btn orange" type="submit" onclick="return confirm('Kirim pilihan ini? Suara tidak dapat diubah setelah dikirim.')">Konfirmasi Pilihan</button></div>
<?php endif; ?>
</form>
<script>document.querySelectorAll('.candidate input').forEach(el=>el.addEventListener('change',()=>{document.querySelectorAll('.candidate').forEach(c=>c.classList.remove('selected'));el.closest('.candidate').classList.add('selected')}));</script>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
