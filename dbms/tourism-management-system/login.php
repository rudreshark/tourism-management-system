<?php
include 'session_init.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['username'] = 'admin';
        header('Location: admin.php');
        exit();
    } else {
        $error = "The credentials you entered are incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Sign In — Wanderlust</title>
</head>
<body style="background: var(--bg-alt); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 2rem;">
    <div style="width: 100%; max-width: 440px;">
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <a href="index.php" class="logo" style="justify-content: center; font-size: 2rem; margin-bottom: 1rem;">
                <div class="logo-icon"><i class="fas fa-compass"></i></div>
                Wander<span>lust</span>
            </a>
            <p style="color: var(--text-muted); font-weight: 600;">Admin Portal Access</p>
        </div>

        <div style="background: white; padding: 3rem; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-xl);">
            <?php if ($error): ?>
                <div style="background: #fef2f2; border: 1px solid #fee2e2; color: var(--danger); padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 2rem; font-weight: 600; font-size: 0.9rem; text-align: center;">
                    <i class="fas fa-circle-exclamation" style="margin-right: 0.5rem;"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-input" placeholder="admin" required autofocus>
                </div>
                <div class="form-group" style="margin-top: 1.5rem;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 2.5rem; padding: 1.25rem;">Sign In to Dashboard</button>
            </form>
        </div>
        
        <div style="margin-top: 2rem; text-align: center;">
            <a href="index.php" style="color: var(--text-muted); font-weight: 700; font-size: 0.9rem;">
                <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i>
                Back to Website
            </a>
        </div>
    </div>
</body>
</html>
