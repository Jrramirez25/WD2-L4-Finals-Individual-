<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
$username = htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0b132b 0%, #1f4287 60%, #2f3278 100%);
            color: #eef2ff;
        }
        .panel {
            width: 100%;
            max-width: 560px;
            padding: 36px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.25);
            text-align: center;
            border: 1px solid rgba(255,255,255,0.14);
        }
        h1 {
            margin-bottom: 16px;
            font-size: 2.4rem;
        }
        p {
            margin: 14px 0;
            line-height: 1.6;
        }
        .button {
            display: inline-block;
            margin-top: 24px;
            padding: 14px 26px;
            border-radius: 14px;
            background: #ffd166;
            color: #0b132b;
            text-decoration: none;
            font-weight: 700;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .button:hover {
            transform: translateY(-2px);
            background: #ffe59c;
        }
    </style>
</head>
<body>
    <div class="panel">
        <h1>Welcome, <?php echo $username; ?></h1>
        <p>You have successfully signed in using vanilla HTML, CSS, JavaScript, and PHP.</p>
        <p>This page is protected with a session-based login.</p>
        <a class="button" href="logout.php">Log Out</a>
    </div>
</body>
</html>