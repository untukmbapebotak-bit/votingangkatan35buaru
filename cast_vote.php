<?php
require_once __DIR__ . '/includes/functions.php';
if (empty($_SESSION['student_id'])) redirect('/index.php');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/voting.php');
verify_csrf();
if (setting($pdo,'voting_open','0') !== '1') { flash('error','Voting sudah ditutup.'); redirect('/voting.php'); }
$sid = (int)$_SESSION['student_id']; $cid = (int)($_POST['candidate_id'] ?? 0);
try {
  $pdo->beginTransaction();
  $check = $pdo->prepare('SELECT id FROM candidates WHERE id=? AND is_active=1 FOR UPDATE'); $check->execute([$cid]);
  if (!$check->fetchColumn()) throw new RuntimeException('Pilihan tidak valid.');
  $ins = $pdo->prepare('INSERT INTO votes(student_id,candidate_id) VALUES(?,?)'); $ins->execute([$sid,$cid]);
  $pdo->commit(); flash('success','Suaramu berhasil direkam. Terima kasih sudah berpartisipasi.');
} catch (Throwable $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  flash('error', $e instanceof PDOException ? 'Suara sudah pernah dikirim atau terjadi kendala. Hubungi admin jika perlu.' : $e->getMessage());
}
redirect('/voting.php');
