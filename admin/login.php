<?php
require_once __DIR__ . '/../includes/functions.php';
if (is_admin()) redirect('/admin/dashboard.php');
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $u=trim((string)($_POST['username']??'')); $p=(string)($_POST['password']??'');
 $q=$pdo->prepare('SELECT id,username,password_hash FROM admins WHERE username=?');$q->execute([$u]);$a=$q->fetch();
 if($a && password_verify($p,$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=(int)$a['id'];$_SESSION['admin_username']=$a['username'];redirect('/admin/dashboard.php');}
 flash('error','Username atau password salah.');
}
$pageTitle='Login Admin';include __DIR__.'/../includes/header.php';
?>
<div class="card form-card"><h2>Admin Portal</h2><p class="muted">Masuk untuk mengelola pemungutan suara.</p>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label>Username</label><input name="username" required></div><div class="field"><label for="admin-password">Password</label><div class="password-wrap"><input id="admin-password" type="password" name="password" autocomplete="current-password" required><button class="password-toggle" type="button" id="toggle-admin-password" aria-label="Tampilkan password" aria-pressed="false">Lihat</button></div></div><button class="btn full">Masuk Admin</button></form></div>
<script>
(() => {
  const field = document.getElementById('admin-password');
  const toggle = document.getElementById('toggle-admin-password');
  if (!field || !toggle) return;
  toggle.addEventListener('click', () => {
    const showing = field.type === 'password';
    field.type = showing ? 'text' : 'password';
    toggle.textContent = showing ? 'Sembunyikan' : 'Lihat';
    toggle.setAttribute('aria-label', showing ? 'Sembunyikan password' : 'Tampilkan password');
    toggle.setAttribute('aria-pressed', String(showing));
  });
})();
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
