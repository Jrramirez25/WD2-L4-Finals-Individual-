<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sample Auth</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }
        .sample-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            padding: 30px;
            border-radius: 22px;
            border: 1px solid #d1d5db;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
        }
        h1 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.9rem;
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
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            font-size: 1rem;
        }
        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #2563eb;
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
        }
        button:hover {
            background: #1d4ed8;
        }
        .message {
            margin-top: 16px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
        }
        .message.error {
            background: #fee2e2;
            border-color: #fecaca;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="sample-card">
        <h1>Sample Authentication</h1>
        <form id="sampleForm" action="sample_auth.php" method="post" novalidate>
            <label for="uname">Username</label>
            <input type="text" id="uname" name="uname" required>

            <label for="pword">Password</label>
            <input type="password" id="pword" name="pword" required>

            <button type="submit">Submit</button>
        </form>

        <?php
        $message = '';
        $messageClass = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_username = isset($_POST['uname']) ? trim($_POST['uname']) : '';
            $user_pword = isset($_POST['pword']) ? trim($_POST['pword']) : '';

            $current_user = 'ManuelMo';
            $current_pword = 'MannyNila';

            if ($user_username === '' || $user_pword === '') {
                $message = 'Both username and password are required.';
                $messageClass = 'error';
            } elseif ($user_username === $current_user && $user_pword === $current_pword) {
                $message = 'Welcome ' . htmlspecialchars($user_username, ENT_QUOTES, 'UTF-8') . '. You are logged in.';
            } elseif ($user_username === $current_user || $user_pword === $current_pword) {
                $message = 'One of your credentials is incorrect.';
                $messageClass = 'error';
            } else {
                $message = 'Your username or password is not registered.';
                $messageClass = 'error';
            }
        }

        if ($message !== '') {
            echo '<div class="message ' . $messageClass . '">' . $message . '</div>';
        }
        ?>
    </div>
    <script>
        const sampleForm = document.getElementById('sampleForm');
        sampleForm.addEventListener('submit', function (event) {
            const username = sampleForm.uname.value.trim();
            const password = sampleForm.pword.value.trim();
            if (!username || !password) {
                event.preventDefault();
                alert('Please enter both username and password.');
            }
        });
    </script>
</body>
</html>