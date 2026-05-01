<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit();
}
$errorMessage = '';
$usernameValue = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'invalid') {
        $errorMessage = 'Invalid username or password.';
    } elseif ($_GET['error'] === 'required') {
        $errorMessage = 'Please fill in both fields.';
    } else {
        $errorMessage = 'Please sign in to continue.';
    }
    $usernameValue = isset($_GET['user']) ? htmlspecialchars($_GET['user'], ENT_QUOTES, 'UTF-8') : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SosyalApp Login</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4d7cff 0%, #2a2a72 100%);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            padding: 32px;
            backdrop-filter: blur(12px);
        }
        h1 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.8rem;
            letter-spacing: 0.02em;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1px solid rgba(255,255,255,0.35);
            border-radius: 10px;
            background: rgba(255,255,255,0.12);
            color: #fff;
            outline: none;
            transition: border-color 0.2s ease;
        }
        input:focus {
            border-color: #9bb7ff;
        }
        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #ff9f43;
            color: #1f1f1f;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        button:hover {
            transform: translateY(-1px);
            background: #ffc86b;
        }
        .message {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .message.error {
            background: rgba(255, 107, 107, 0.15);
            border-color: rgba(255, 107, 107, 0.35);
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Sign in to SosyalApp</h1>
        <?php if ($errorMessage): ?>
            <div class="message error" id="errorMessage"><?php echo $errorMessage; ?></div>
        <?php else: ?>
            <div class="message">Enter your credentials to continue.</div>
        <?php endif; ?>

        <form id="loginForm" action="auth.php" method="post" novalidate>
            <label for="uname">Username</label>
            <input type="text" id="uname" name="uname" value="<?php echo $usernameValue; ?>" autocomplete="username" required>

            <label for="pword">Password</label>
            <input type="password" id="pword" name="pword" autocomplete="current-password" required>

            <button type="submit">Log In</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const errorElement = document.getElementById('errorMessage');

        form.addEventListener('submit', function(event) {
            const username = form.uname.value.trim();
            const password = form.pword.value.trim();

            if (!username || !password) {
                event.preventDefault();
                if (errorElement) {
                    errorElement.textContent = 'Both username and password are required.';
                    errorElement.classList.add('error');
                }
            }
        });
    </script>
</body>
</html>