<?php
require_once 'auth.php';

$user = $auth->getCurrentUser();

if($user) {
    header('Location: ' . ($user['type'] === 'student' ? 'dashboard-student.php' : 'dashboard-tutor.php'));
    exit;
}

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $auth->login(
        $_POST['email'] ?? '',
        $_POST['password'] ?? ''
    );
    
    if($result['success']) {
        if($result['user_type'] === 'student') {
            header('Location: dashboard-student.php');
        } else {
            header('Location: dashboard-tutor.php');
        }
        exit;
    } else {
        $error = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TutorFinder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); min-height: 100vh;">
    <!-- HEADER -->
    <header>
        <div class="container">
            <a href="index.php" class="logo">
                <span>📚</span> TutorFinder
            </a>
            <nav>
                <a href="index.php">Home</a>
                <a href="tutors.php">Find Tutors</a>
            </nav>
            <div class="auth-buttons">
                <a href="signup.php" class="btn btn-secondary">Sign Up</a>
            </div>
        </div>
    </header>

    <section class="hero-section">
        <div class="container">
            <div style="max-width: 500px; margin: 0 auto;">
                <div class="card" style="backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.95);">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <h1 style="font-size: 2rem; color: var(--dark); margin-bottom: 0.5rem;">Welcome Back!</h1>
                        <p style="color: var(--text-light);">Login to your TutorFinder account</p>
                    </div>

                    <?php if($error): ?>
                        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <!-- DEMO CREDENTIALS -->
                    <div class="alert alert-info">
                        <strong>Demo Accounts:</strong><br>
                        Student: aryan.kapoor@student.com<br>
                        Tutor: rajesh.kumar@tutorfinder.com<br>
                        Password: password123
                    </div>

                    <form method="POST" data-validate>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="your@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-weight: normal;">
                                <input type="checkbox" name="remember" style="width: 18px; height: 18px; cursor: pointer;">
                                <span>Remember me</span>
                            </label>
                            <a href="#" style="color: var(--primary); text-decoration: none; font-weight: 600;">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">Login</button>

                        <div style="text-align: center; margin-top: 1.5rem;">
                            <p style="color: var(--text-light);">Don't have an account? 
                                <a href="signup.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Sign up here</a>
                            </p>
                        </div>
                    </form>
                </div>

                <!-- Info Section -->
                <div style="margin-top: 2rem; text-align: center;">
                    <p style="color: white; margin-bottom: 1rem;">Not sure which account to create?</p>
                    <div class="grid grid-2" style="gap: 1rem;">
                        <div style="background: rgba(255, 255, 255, 0.1); padding: 1rem; border-radius: 8px; color: white; backdrop-filter: blur(10px);">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">📚</div>
                            <strong>Student Account</strong>
                            <p style="font-size: 0.9rem; margin-top: 0.5rem; opacity: 0.8;">Find tutors and schedule sessions</p>
                        </div>
                        <div style="background: rgba(255, 255, 255, 0.1); padding: 1rem; border-radius: 8px; color: white; backdrop-filter: blur(10px);">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">👨‍🏫</div>
                            <strong>Tutor Account</strong>
                            <p style="font-size: 0.9rem; margin-top: 0.5rem; opacity: 0.8;">Teach students and share reels</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>