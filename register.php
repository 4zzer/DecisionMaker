<?php
session_start();
require_once 'connection/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username_val = '';
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Keep inputs in fields if error occurs
    $username_val = htmlspecialchars($username);
    $email_val = htmlspecialchars($email);

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($username) < 3 || strlen($username) > 20 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username must be 3-20 characters and contain only letters, numbers, and underscores.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        try {
            // Check if username already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $error = 'Username is already taken.';
            } else {
                // Check if email already exists
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = 'Email is already registered.';
                } else {
                    // Create user
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                    $stmt->execute([$username, $email, $hashed_password]);

                    // Get new user ID and establish session
                    $user_id = $pdo->lastInsertId();
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $username;

                    header('Location: index.php');
                    exit;
                }
            }
        } catch (PDOException $e) {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | DecisionMaker</title>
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
            border-color: var(--color-utility);
            box-shadow: 0 0 0 1px var(--color-utility);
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
            background: var(--color-utility);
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
            <h2>Create an Account</h2>

            <?php if (!empty($error)): ?>
                <div class="error-box">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input class="form-input" type="text" id="username" name="username" value="<?php echo $username_val; ?>" placeholder="e.g., alex_decides" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input class="form-input" type="email" id="email" name="email" value="<?php echo $email_val; ?>" placeholder="e.g., alex@example.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-input" type="password" id="password" name="password" placeholder="At least 6 characters" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input class="form-input" type="password" id="confirm_password" name="confirm_password" placeholder="Repeat your password" required>
                </div>

                <button type="submit" class="btn-submit">REGISTER FREE</button>
            </form>

            <div class="auth-switch">
                Already have an account? <a href="login.php">Log In</a>
            </div>
        </div>
    </div>

</body>
</html>
