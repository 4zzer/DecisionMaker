<?php
session_start();
require_once 'connection/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$login_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_input = trim($_POST['login_input'] ?? '');
    $password = $_POST['password'] ?? '';

    $login_val = htmlspecialchars($login_input);

    if (empty($login_input) || empty($password)) {
        $error = 'All fields are required.';
    } else {
        try {
            // Find user by username or email
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$login_input, $login_input]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Password matches, log user in
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid username/email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In | DecisionMaker</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800;900&family=Public+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-main: #dfded9; 
            --bg-card: #ffffff;
            --text-dark: #1c1917;
            --text-muted: #57534e;
            --border-thick: 4px solid #1c1917;
            --border-thin: 2px solid #1c1917;
            --shadow-flat-sm: 4px 4px 0px #1c1917;
            --shadow-flat-md: 8px 8px 0px #1c1917;
            --color-utility: #3b82f6; /* Sky Blue */
            --color-pink: #ec4899;
            --font-display: 'Lexend', sans-serif;
            --font-body: 'Public Sans', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background-color: var(--bg-main); color: var(--text-dark);
            font-family: var(--font-body); min-height: 100vh;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            background-image: radial-gradient(rgba(28, 25, 23, 0.15) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
            padding: 20px;
        }

        .auth-container {
            width: 100%; max-width: 440px;
            display: flex; flex-direction: column; gap: 20px;
        }

        /* Logo link at top */
        .logo-wrapper {
            text-align: center;
            margin-bottom: 5px;
        }
        .logo-wrapper a {
            font-family: var(--font-display);
            font-size: 28px;
            font-weight: 900;
            text-decoration: none;
            color: var(--text-dark);
            letter-spacing: -0.5px;
            text-transform: uppercase;
        }

        /* Card styles */
        .auth-card {
            background: var(--bg-card);
            border: var(--border-thick);
            border-radius: 16px;
            padding: 32px;
            box-shadow: var(--shadow-flat-md);
        }

        .auth-card h2 {
            font-family: var(--font-display);
            font-size: 1.8rem;
            font-weight: 900;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        /* Errors alert box */
        .error-box {
            background: #fecaca;
            border: var(--border-thin);
            color: var(--text-dark);
            padding: 12px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 20px;
            box-shadow: 4px 4px 0px #ef4444;
        }

        /* Form groups */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        .form-label {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
            padding: 12px 16px;
            font-family: var(--font-body);
            font-weight: 600;
            font-size: 15px;
            border: var(--border-thin);
            border-radius: 8px;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--color-pink);
            box-shadow: 0 0 0 1px var(--color-pink);
        }

        /* Submit action button */
        .btn-submit {
            width: 100%;
            font-family: var(--font-display);
            font-size: 1.1rem;
            font-weight: 800;
            padding: 14px;
            border: var(--border-thick);
            border-radius: 10px;
            background: var(--color-pink);
            color: #ffffff;
            cursor: pointer;
            box-shadow: var(--shadow-flat-sm);
            transition: all 0.1s;
            margin-top: 10px;
        }
        .btn-submit:active {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px #1c1917;
        }

        /* Switch auth page link */
        .auth-switch {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
        }
        .auth-switch a {
            color: var(--text-dark);
            text-decoration: underline;
            font-weight: 800;
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <div class="logo-wrapper">
            <a href="index.php">🎯 DecisionMaker</a>
        </div>

        <div class="auth-card">
            <h2>Welcome Back</h2>

            <?php if (!empty($error)): ?>
                <div class="error-box">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label class="form-label" for="login_input">Username or Email</label>
                    <input class="form-input" type="text" id="login_input" name="login_input" value="<?php echo $login_val; ?>" placeholder="Enter username or email" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-input" type="password" id="password" name="password" placeholder="Enter password" required>
                </div>

                <button type="submit" class="btn-submit">LOG IN</button>
            </form>

            <div class="auth-switch">
                Don't have an account? <a href="register.php">Sign Up</a>
            </div>
        </div>
    </div>

</body>
</html>
