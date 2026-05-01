<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$user_username = isset($_POST['uname']) ? trim($_POST['uname']) : '';
$user_pword = isset($_POST['pword']) ? trim($_POST['pword']) : '';

if ($user_username === '' || $user_pword === '') {
    header('Location: login.php?error=required&user=' . urlencode($user_username));
    exit();
}

$current_user = 'akonalng';
$current_pword = '143';

if ($user_username === $current_user && $user_pword === $current_pword) {
    $_SESSION['user'] = $user_username;
    header('Location: dashboard.php');
    exit();
}

header('Location: login.php?error=invalid&user=' . urlencode($user_username));
exit();
?>