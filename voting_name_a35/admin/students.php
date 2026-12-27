<?php
require_once __DIR__.'/../includes/functions.php';
require_admin();
flash('success','Pengelolaan peserta sekarang tersedia melalui fitur Import Peserta di Dashboard.');
redirect('/admin/dashboard.php');
