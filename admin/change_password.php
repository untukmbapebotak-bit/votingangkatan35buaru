<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $oldPassword = (string)($_POST['old_password'] ?? '');
    $newPassword = (string)($_POST['new_password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');

    if ($oldPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $errors[] = 'Semua kolom wajib diisi.';
    } elseif (strlen($newPassword) < 8) {
        $errors[] = 'Password baru minimal 8 karakter.';
    } elseif ($newPassword !== $confirmPassword) {
        $errors[] = 'Konfirmasi password baru tidak sama.';
    } elseif ($oldPassword === $newPassword) {
        $errors[] = 'Password baru harus berbeda dari password lama.';
    } else {
        $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ? LIMIT 1');
        $stmt->execute([(int)$_SESSION['admin_id']]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($oldPassword, $admin['password_hash'])) {
            $errors[] = 'Password lama yang kamu masukkan salah.';
        } else {
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
            $update->execute([$newHash, (int)$_SESSION['admin_id']]);
            session_regenerate_id(true);
            flash('success', 'Password admin berhasil diperbarui. Gunakan password baru saat login berikutnya.');
            redirect('/admin/change_password.php');
        }
    }
}

$pageTitle = 'Ganti Password Admin';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_nav.php';
?>
<div class="card form-card">
    <h1>Ganti Password Admin</h1>
    <p class="muted">Perbarui password akun admin secara aman tanpa membuka phpMyAdmin.</p>

    <?php if ($errors): ?>
        <div class="alert error" role="alert">
            <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <?php
        $fields = [
            ['old_password', 'Password Lama', 'current-password'],
            ['new_password', 'Password Baru', 'new-password'],
            ['confirm_password', 'Konfirmasi Password Baru', 'new-password'],
        ];
        foreach ($fields as [$name, $label, $autocomplete]):
        ?>
            <div class="field">
                <label for="<?= e($name) ?>"><?= e($label) ?></label>
                <div class="password-wrap">
                    <input id="<?= e($name) ?>" type="password" name="<?= e($name) ?>"
                           autocomplete="<?= e($autocomplete) ?>" required
                           <?= $name !== 'old_password' ? 'minlength="8"' : '' ?>>
                    <button class="password-toggle" type="button" data-toggle="<?= e($name) ?>"
                            aria-label="Tampilkan <?= e(strtolower($label)) ?>" aria-pressed="false">Lihat</button>
                </div>
            </div>
        <?php endforeach; ?>
        <p class="muted small">Gunakan minimal 8 karakter. Kombinasikan huruf, angka, dan simbol agar lebih aman.</p>
        <button class="btn full" type="submit">Simpan Password Baru</button>
    </form>
</div>
<script>
(() => {
    document.querySelectorAll('[data-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.toggle);
            if (!input) return;
            const showing = input.type === 'password';
            input.type = showing ? 'text' : 'password';
            button.textContent = showing ? 'Sembunyikan' : 'Lihat';
            button.setAttribute('aria-pressed', String(showing));
        });
    });
})();
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
