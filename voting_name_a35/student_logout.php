<?php
require_once __DIR__ . '/includes/functions.php';
unset($_SESSION['student_id'],$_SESSION['student_name']);
session_regenerate_id(true);
redirect('/index.php');
