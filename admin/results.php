<?php
require_once __DIR__.'/../includes/functions.php';require_admin();
if(isset($_GET['export'])){header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="hasil_voting.csv"');$o=fopen('php://output','w');fputcsv($o,['Nama Kandidat','Jumlah Suara']);$q=$pdo->query('SELECT c.name,COUNT(v.id) total FROM candidates c LEFT JOIN votes v ON v.candidate_id=c.id GROUP BY c.id ORDER BY total DESC,c.name');while($r=$q->fetch())fputcsv($o,$r);fclose($o);exit;}
$pageTitle='Hasil Voting';include __DIR__.'/../includes/header.php';include __DIR__.'/_nav.php';
$rows=$pdo->query('SELECT c.id,c.name,c.description,COUNT(v.id) total FROM candidates c LEFT JOIN votes v ON v.candidate_id=c.id GROUP BY c.id ORDER BY total DESC,c.name')->fetchAll();$total=voted_count($pdo);
?>
<h1 style="font-family:'Plus Jakarta Sans'">Hasil Pemungutan Suara</h1><p class="muted">Halaman ini hanya dapat diakses oleh admin.</p><div class="card"><div class="muted">Total suara masuk</div><div class="stat"><?= $total ?></div></div>
<div class="card" style="margin-top:18px"><div class="toolbar"><h2>Perolehan Suara</h2><a class="btn blue" href="<?= BASE_URL ?>/admin/results.php?export=1">Ekspor CSV</a></div>
<?php foreach($rows as $r): $pct=$total?round($r['total']/$total*100,1):0; ?><div style="margin:20px 0"><div class="toolbar"><b><?= e($r['name']) ?></b><b><?= (int)$r['total'] ?> suara · <?= $pct ?>%</b></div><div class="progress"><span style="width:<?= $pct ?>%"></span></div></div><?php endforeach; ?>
<?php if(!$rows): ?><p class="muted">Belum ada kandidat.</p><?php endif; ?></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
