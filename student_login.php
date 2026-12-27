<?php
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/index.php');
verify_csrf();

$name = trim(preg_replace('/\s+/', ' ', (string)($_POST['full_name'] ?? '')));
$class = trim(preg_replace('/\s+/', ' ', (string)($_POST['class_name'] ?? '')));
if ($name === '' || $class === '') {
    flash('error', 'Nama lengkap dan kelas wajib diisi.');
    redirect('/index.php#masuk');
}
if (mb_strlen($name) > 150 || mb_strlen($class) > 80) {
    flash('error', 'Nama atau kelas terlalu panjang.');
    redirect('/index.php#masuk');
}

try {
    // Peserta tidak perlu diimpor terlebih dahulu. Identitas dibuat otomatis saat pertama kali masuk.
    $find = $pdo->prepare('SELECT id, full_name, class_name FROM students WHERE LOWER(TRIM(full_name))=LOWER(TRIM(?)) AND LOWER(TRIM(class_name))=LOWER(TRIM(?)) LIMIT 1');
    $find->execute([$name, $class]);
    $student = $find->fetch();

    if (!$student) {
        try {
            $create = $pdo->prepare('INSERT INTO students(full_name, class_name) VALUES(?, ?)');
            $create->execute([$name, $class]);
            $student = ['id' => (int)$pdo->lastInsertId(), 'full_name' => $name, 'class_name' => $class];
        } catch (PDOException $insertError) {
            // Jika dua orang mengirim identitas yang sama hampir bersamaan, ambil data yang sudah dibuat.
            if ($insertError->getCode() !== '23000') throw $insertError;
            $find->execute([$name, $class]);
            $student = $find->fetch();
            if (!$student) throw $insertError;
        }
    }

    $checkVote = $pdo->prepare('SELECT id FROM votes WHERE student_id = ? LIMIT 1');
    $checkVote->execute([(int)$student['id']]);
    if ($checkVote->fetchColumn()) {
        flash('error', 'Nama dan kelas ini sudah digunakan untuk voting. Setiap identitas hanya dapat memilih satu kali.');
        redirect('/index.php#masuk');
    }

    session_regenerate_id(true);
    $_SESSION['student_id'] = (int)$student['id'];
    $_SESSION['student_name'] = $student['full_name'];
    $_SESSION['student_class'] = $student['class_name'];
    redirect('/voting.php');
} catch (Throwable $e) {
    flash('error', 'Terjadi kendala saat memproses identitas. Silakan coba kembali.');
    redirect('/index.php#masuk');
}
