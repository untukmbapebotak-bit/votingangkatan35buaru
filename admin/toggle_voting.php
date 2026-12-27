<?php
require_once __DIR__.'/../includes/functions.php';require_admin();if($_SERVER['REQUEST_METHOD']!=='POST')redirect('/admin/dashboard.php');verify_csrf();
set_setting($pdo,'voting_open',($_POST['open']??'0')==='1'?'1':'0');flash('success','Status voting berhasil diperbarui.');redirect('/admin/dashboard.php');
