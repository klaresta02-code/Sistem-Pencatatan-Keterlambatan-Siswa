<?php
require 'auth.php';
if (empty($_SESSION['user'])) {
    header('Location: login.php');
} else {
    header('Location: ' . HALAMAN_ROLE[$_SESSION['user']['role']]);
}
exit;
